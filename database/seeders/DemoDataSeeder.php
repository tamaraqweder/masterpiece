<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use App\Models\User;
use App\Models\TicketType;
use App\Models\TimeSlot;
use App\Models\Booking;
use App\Models\BookingTicket;
use App\Models\Payment;
use App\Models\Review;

class DemoDataSeeder extends Seeder
{
    public function run(): void
    {
        if (!app()->environment('local')) {
            return;
        }

        if (User::withTrashed()
            ->where('email', 'visitor1@demo.example')
            ->exists()) {

            $this->command->warn('Demo data already exists.');
            return;
        }

        DB::transaction(function () {

            // 1. Create 30 Visitors

            $visitors = [];
            $password = Hash::make(Str::random(32));

            for ($i = 1; $i <= 30; $i++) {

                $visitors[] = User::create([
                    'name' => 'Visitor ' . $i,
                    'email' => 'visitor' . $i . '@demo.example',
                    'password' => $password,
                    'phone' => '07900000' . str_pad($i, 2, '0', STR_PAD_LEFT),
                    'role' => 'visitor',
                    'status' => 'active',
                ]);
            }

            // 2. Create 5 Pending Staff

            for ($i = 1; $i <= 5; $i++) {

                User::create([
                    'name' => 'Staff ' . $i,
                    'email' => 'staff' . $i . '@demo.example',
                    'password' => $password,
                    'role' => 'staff',
                    'status' => 'pending',
                ]);
            }

            // 3. Create Ticket Type

            $ticketType = TicketType::create([
                'name' => 'Demo General Admission',
                'description' => 'Museum entrance ticket',
                'price' => 3,
                'is_active' => true,
            ]);

            // 4. Create Time Slots

            $slots = [];

            for ($i = -7; $i <= 7; $i++) {

                $start = now()->addDays($i)->setTime(10, 0);

                $slots[$i] = TimeSlot::create([
                    'start_at' => $start,
                    'end_at' => $start->copy()->addHours(2),
                    'capacity' => 100,
                    'status' => 'available',
                ]);
            }

            // 5. Booking Statuses

            $statuses = [
                'confirmed' => 12,
                'waiting' => 6,
                'inside' => 8,
                'completed' => 18,
                'cancelled' => 4,
                'absent' => 2,
            ];

            $bookingIndex = 0;
            $reviewCount = 0;

            // 6. Create Bookings

            foreach ($statuses as $status => $count) {

                for ($i = 1; $i <= $count; $i++) {

                    $bookingIndex++;

                    $visitor = $visitors[array_rand($visitors)];

                    $visitorCount = rand(2, 5);

                    $totalPrice = $visitorCount * $ticketType->price;

                    $slot = match ($status) {
                        'confirmed' => $slots[rand(1, 7)],
                        'waiting', 'inside' => $slots[0],
                        default => $slots[rand(-7, -1)],
                    };

                    // Generate Unique Booking Number

                    do {
                        $bookingNumber = 'CMJ-' . random_int(100000, 999999);

                    } while (
                        Booking::withTrashed()
                            ->where('booking_number', $bookingNumber)
                            ->exists()
                    );

                    $booking = Booking::create([
                        'user_id' => $visitor->id,
                        'time_slot_id' => $slot->id,
                        'booking_number' => $bookingNumber,
                        'qr_code_token' => Str::random(32),
                        'visitor_count' => $visitorCount,
                        'total_price' => $totalPrice,
                        'status' => $status,

                        'check_in_time' => in_array($status, [
                            'waiting', 'inside', 'completed'
                        ]) ? $slot->start_at : null,

                        'entry_time' => in_array($status, [
                            'inside', 'completed'
                        ]) ? $slot->start_at : null,

                        'completion_time' => $status === 'completed'
                            ? $slot->end_at : null,

                        'cancellation_time' => $status === 'cancelled'
                            ? now()->subDays(8) : null,
                    ]);

                    // 7. Booking Tickets

                    BookingTicket::create([
                        'booking_id' => $booking->id,
                        'ticket_type_id' => $ticketType->id,
                        'quantity' => $visitorCount,
                        'unit_price' => $ticketType->price,
                        'subtotal' => $totalPrice,
                    ]);

                    // 8. Payments

                    Payment::create([
                        'booking_id' => $booking->id,
                        'amount' => $totalPrice,
                        'currency' => 'JOD',
                        'status' => $status === 'cancelled'
                            ? 'cancelled' : 'paid',

                        'paid_at' => $status === 'cancelled'
                            ? null : now()->subDays(8),
                    ]);

                    // 9. Reviews

                    if ($status === 'completed') {

                        $reviewCount++;

                        Review::create([
                            'user_id' => $visitor->id,
                            'booking_id' => $booking->id,
                            'rating' => rand(3, 5),
                            'review_comment' => 'A wonderful museum experience!',
                            'approval_status' => $reviewCount <= 8
                                ? 'pending' : 'approved',
                            'review_date' => now(),
                        ]);
                    }
                }
            }
        });

        $this->command->info('Demo data created successfully!');
    }
}