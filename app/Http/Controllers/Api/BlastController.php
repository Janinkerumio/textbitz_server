<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Blast;
use App\Models\Recipients;
use App\Http\Requests\BlastRequest;
use App\Http\Requests\RecipientsRequest;
use App\Jobs\SendBlastJob;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;

class BlastController extends Controller
{
    public function pushToClient(Request $request, Blast $blast)
    {
        abort_unless($blast->user->id === $request->user()->id, 403);

        return response()->json(['status' => $blast->status]);
    }

    public function storeBlast(BlastRequest $request)
    {
        $user = $request->user();
        $validated = $request->validated();

        Log::info('Raw incoming blast request', [
            'raw' => $request->all(),
            'validated' => $validated,
        ]);

        $existing = Blast::where('uuid', $validated['local_uuid'])
            ->where('user_id', $user->id)
            ->first();

        if ($existing) {
            return response()->json([
                'blast_id' => $existing->id,
            ]);
        }

        $blast = DB::transaction(function () use ($user, $validated) {
            return Blast::create([
                'uuid' => $validated['local_uuid'],
                'user_id' => $user->id,
                'template_id' => $validated['template_id'] ?? null,
                'title' => $validated['title'],
                'blast' => $validated['message'],
                'slug' => $validated['slug'] ?? null,
                'send_mode' => $validated['send_mode'],
                'type' => $validated['type'],
                'status' => Blast::STATUS_QUEUED,
            ]);
        });

        Log::info('Blast synced from client', ['blast_id' => $blast->id, 'user_id' => $user->id]);

        return response()->json([
            'blast_id' => $blast->id,
        ], 201);
    }

    public function storeRecipients(RecipientsRequest $request, Blast $blast)
    {
        Log::info('Raw incoming recipients request', [
            'blast_id' => $blast->id,
            'raw' => $request->all(),
        ]);

        $user = $request->user();

        abort_unless($blast->user_id === $user->id, 403);

        $recipients = collect($request->validated('recipients'));

        DB::transaction(function () use ($blast, $recipients) {
            $rows = $recipients->map(function (array $recipient) use ($blast) {
                if (!array_key_exists('local_contact_id', $recipient)) {
                    Log::error('Recipient missing local_contact_id', ['recipients' => $recipient, 'blast_id' => $blast->id]);
                    throw new \RuntimeException('Recipient payload missing local_contact_id');
                }

                return [
                    'blast_id' => $blast->id,
                    'contact_id' => $recipient['local_contact_id'],
                    'mobile_num' => $recipient['phone_num'],
                    'name' => $recipient['contact_name'],
                    'message' => $recipient['message'],
                    'status' => Recipients::STATUS_QUEUED,
                    'created_at' => now(),
                    'updated_at' => now(),
                ];
            })->all();

            Recipients::upsert(
                $rows,
                uniqueBy: ['blast_id', 'contact_id'],
                update: ['mobile_num', 'updated_at'],
            );

            $blast->update(['recipients' => $blast->recipients()->count()]);
        });

        SendBlastJob::dispatch($blast);

        Log::info('Recipient chunk synced', ['blast_id' => $blast->id, 'count' => $recipients->count()]);

        return response()->json(['synced' => $recipients->count()]);
    }
}
