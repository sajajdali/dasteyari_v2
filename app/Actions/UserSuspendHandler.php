<?php

namespace App\Actions;

class UserSuspendHandler
{
    public function handle($subject, array $payload, array $config, $actor): void
    {
        $subject->update(['active' => false]);
        \Illuminate\Support\Facades\DB::table('sessions')->where('user_id', $subject->id)->delete();
    }
}
