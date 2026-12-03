<?php

namespace Database\Seeders;

use App\Models\ChatRoom;
use App\Models\ChatRoomMember;
use App\Models\User;
use App\Services\ChatService;
use Illuminate\Database\Seeder;

class ChatGroupSeeder extends Seeder
{
    public function run(): void
    {
        // Hapus semua keanggotaan dan grup lama (kecuali private room)
        // agar tidak ada member salah yang tersisa dari run sebelumnya
        $groupRoomIds = ChatRoom::where('type', 'group')->pluck('id');
        ChatRoomMember::whereIn('room_id', $groupRoomIds)->delete();
        ChatRoom::where('type', 'group')->delete();

        $chatService = app(ChatService::class);

        User::where('status', 'active')
            ->with(['jabatan', 'unit', 'kppn', 'jabatanTambahan.jabatan'])
            ->chunk(50, function ($users) use ($chatService) {
                foreach ($users as $user) {
                    $chatService->setupGroupsForUser($user);
                }
            });

        $this->command->info('Grup chat berhasil dibangun ulang untuk semua user aktif.');
    }
}
