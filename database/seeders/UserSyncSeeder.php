<?php

declare(strict_types=1);

namespace Database\Seeders;

use App\Models\SchoolClass;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Str;

class UserSyncSeeder extends Seeder
{
    public function run(): void
    {
        $classNames = [
            'PPLG X-1',
            'PPLG XI-1',
            'DKV X-1',
            'DKV XI-1',
            'MPLB X-1',
            'MPLB XI-1',
        ];

        $pembinaAccounts = [
            ['name' => 'Ria Aryalita', 'username' => 'riaaryalita'],
            ['name' => 'Nadia Fauziah', 'username' => 'nadiafauziah'],
        ];

        $studentAccounts = [
            // PPLG X-1
            ['name' => 'Rafi Ramadhan', 'username' => 'rafiramadhan', 'class' => 'PPLG X-1'],
            ['name' => 'Salsa Azzahra', 'username' => 'salsaazzahra', 'class' => 'PPLG X-1'],
            ['name' => 'Dimas Nugraha', 'username' => 'dimasnugraha', 'class' => 'PPLG X-1'],
            // PPLG XI-1 (includes mohkhanapi)
            ['name' => 'Moh. Khanapi', 'username' => 'mohkhanapi', 'class' => 'PPLG XI-1'],
            ['name' => 'Alya Putri', 'username' => 'alyaputri', 'class' => 'PPLG XI-1'],
            ['name' => 'Bagas Pratama', 'username' => 'bagaspratama', 'class' => 'PPLG XI-1'],
            // DKV X-1
            ['name' => 'Keisha Maharani', 'username' => 'keishamaharani', 'class' => 'DKV X-1'],
            ['name' => 'Farel Kurniawan', 'username' => 'farelkurniawan', 'class' => 'DKV X-1'],
            ['name' => 'Nayla Salsabila', 'username' => 'naylasalsabila', 'class' => 'DKV X-1'],
            // DKV XI-1
            ['name' => 'Zaki Hidayat', 'username' => 'zakihidayat', 'class' => 'DKV XI-1'],
            ['name' => 'Tiara Kusuma', 'username' => 'tiarakusuma', 'class' => 'DKV XI-1'],
            ['name' => 'Ilham Maulana', 'username' => 'ilhammulana', 'class' => 'DKV XI-1'],
            // MPLB X-1
            ['name' => 'Cinta Amelia', 'username' => 'cintaamelia', 'class' => 'MPLB X-1'],
            ['name' => 'Galih Saputra', 'username' => 'galihsaputra', 'class' => 'MPLB X-1'],
            ['name' => 'Vina Octaviani', 'username' => 'vinaoctaviani', 'class' => 'MPLB X-1'],
            // MPLB XI-1
            ['name' => 'Raka Wijaya', 'username' => 'rakawijaya', 'class' => 'MPLB XI-1'],
            ['name' => 'Melati Anggraini', 'username' => 'melatianggraini', 'class' => 'MPLB XI-1'],
            ['name' => 'Bima Santoso', 'username' => 'bimasantoso', 'class' => 'MPLB XI-1'],
        ];

        $credentials = DB::transaction(function () use ($classNames, $pembinaAccounts, $studentAccounts): array {
            $classes = [];
            foreach ($classNames as $className) {
                $classes[$className] = SchoolClass::firstOrCreate(['name' => $className]);
            }

            $syncedUserIds = [];
            $outputCredentials = [];

            // Primary pembina: preserve existing primary pembina record (e.g. id=1 / 'pembina' / 'riaaryalita') so owned materials/quizzes remain linked
            foreach ($pembinaAccounts as $index => $account) {
                $plainPassword = $this->generatePassword($account['username']);
                $existing = User::where('username', $account['username'])->first();

                if ($existing === null && $index === 0) {
                    $existing = User::where('role', 'pembina')->orderBy('id')->first();
                }

                if ($existing !== null) {
                    $existing->update([
                        'name' => $account['name'],
                        'username' => $account['username'],
                        'password' => Hash::make($plainPassword),
                        'role' => 'pembina',
                        'class_id' => null,
                    ]);
                    $user = $existing;
                } else {
                    $user = User::create([
                        'name' => $account['name'],
                        'username' => $account['username'],
                        'password' => Hash::make($plainPassword),
                        'role' => 'pembina',
                        'class_id' => null,
                    ]);
                }

                $syncedUserIds[] = $user->id;
                $outputCredentials[] = [
                    'role' => 'Pembina',
                    'name' => $user->name,
                    'username' => $user->username,
                    'password' => $plainPassword,
                    'class' => '-',
                ];
            }

            foreach ($studentAccounts as $account) {
                $plainPassword = $this->generatePassword($account['username']);
                $classId = $classes[$account['class']]->id;

                $user = User::updateOrCreate(
                    ['username' => $account['username']],
                    [
                        'name' => $account['name'],
                        'password' => Hash::make($plainPassword),
                        'role' => 'siswa',
                        'class_id' => $classId,
                    ]
                );

                $syncedUserIds[] = $user->id;
                $outputCredentials[] = [
                    'role' => 'Siswa',
                    'name' => $user->name,
                    'username' => $user->username,
                    'password' => $plainPassword,
                    'class' => $account['class'],
                ];
            }

            // Remove stale dummy/old users that are not in the newly synced list
            User::whereNotIn('id', $syncedUserIds)->delete();

            return $outputCredentials;
        });

        $this->writeLogs($credentials);
    }

    private function generatePassword(string $username): string
    {
        $prefix = Str::lower(preg_replace('/[^a-z]/i', '', $username) ?: 'user');
        $prefix = substr($prefix, 0, 5);

        return $prefix.random_int(1000, 9999);
    }

    /**
     * @param  array<int, array{role: string, name: string, username: string, password: string, class: string}>  $credentials
     */
    private function writeLogs(array $credentials): void
    {
        $timestamp = now()->format('Y-m-d H:i:s');
        $lines = [
            "Credentials Synced ({$timestamp}):",
            '',
        ];

        foreach ($credentials as $item) {
            $classSuffix = $item['class'] !== '-' ? " ({$item['class']})" : '';
            $lines[] = "{$item['role']}: {$item['username']} / {$item['password']} — {$item['name']}{$classSuffix}";
        }

        $content = implode(PHP_EOL, $lines).PHP_EOL;

        if (! app()->runningUnitTests()) {
            file_put_contents(storage_path('credentials.txt'), $content);
        }

        Log::info('User login credentials synced for pembina and siswa', [
            'synced_at' => $timestamp,
            'total_users' => count($credentials),
            'credentials' => $credentials,
        ]);
    }
}
