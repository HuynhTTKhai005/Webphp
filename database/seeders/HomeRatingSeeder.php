<?php

namespace Database\Seeders;

use App\Models\HomeRating;
use App\Models\Role;
use App\Models\User;
use Illuminate\Database\Seeder;

class HomeRatingSeeder extends Seeder
{
    public function run(): void
    {
        $customerRoleId = Role::query()->where('name', 'customer')->value('id') ?? 3;

        $users = User::query()
            ->where('role_id', $customerRoleId)
            ->orderBy('id')
            ->limit(6)
            ->get();

        $comments = [
            'Món ăn ngon, vị đậm đà. Mình sẽ quay lại lần sau.',
            'Phục vụ nhanh, đồ ăn còn nóng và trình bày đẹp.',
            'Không gian sạch sẽ, phù hợp đi cùng gia đình.',
            'Mì cay đúng vị, topping đầy đặn và giá hợp lý.',
            'Nhân viên hỗ trợ nhiệt tình, trải nghiệm rất tốt.',
            'Đóng gói cẩn thận khi giao hàng, rất hài lòng.',
            'Nước dùng thơm, khẩu vị vừa miệng.',
            'Sẽ giới thiệu bạn bè ghé quán.',
        ];

        $seedRows = [];

        if ($users->isNotEmpty()) {
            foreach ($users as $index => $user) {
                $seedRows[] = [
                    'user_id' => $user->id,
                    'guest_name' => null,
                    'rating' => [5, 4, 5, 5, 4, 5][$index % 6],
                    'comment' => $comments[$index % count($comments)],
                    'is_visible' => true,
                    'created_at' => now()->subDays(rand(0, 20))->subMinutes(rand(0, 300)),
                ];
            }
        }

        // Thêm một vài đánh giá khách vãng lai để giao diện phong phú hơn
        $seedRows[] = [
            'user_id' => null,
            'guest_name' => 'Khách vãng lai',
            'rating' => 5,
            'comment' => 'Rất ưng ý, phục vụ nhanh và thân thiện.',
            'is_visible' => true,
            'created_at' => now()->subDays(1),
        ];

        $seedRows[] = [
            'user_id' => null,
            'guest_name' => 'Bạn Minh',
            'rating' => 4,
            'comment' => 'Đồ ăn ngon, sẽ ủng hộ tiếp.',
            'is_visible' => true,
            'created_at' => now()->subDays(3),
        ];

        foreach ($seedRows as $row) {
            $exists = HomeRating::query()
                ->where('user_id', $row['user_id'])
                ->where('guest_name', $row['guest_name'])
                ->where('comment', $row['comment'])
                ->exists();

            if (! $exists) {
                HomeRating::query()->create($row);
            }
        }
    }
}
