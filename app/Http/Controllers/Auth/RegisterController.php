<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Http\Requests\RegisterRequest;
use App\Models\Account;
use App\Models\StoredFile;
use Illuminate\Database\UniqueConstraintViolationException;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;
use Illuminate\View\View;
use Throwable;

class RegisterController extends Controller
{
    /**
     * Show the registration form.
     */
    public function create(): View
    {
        return view('auth.register');
    }

    /**
     * Create the student account in "pending" status for Admin KTM review.
     */
    public function store(RegisterRequest $request): RedirectResponse
    {
        $ktmPath = StoredFile::storeUploaded($request->file('ktm'), 'ktm', 'local');
        $email = $request->string('email')->toString();
        $nim = $request->string('student_id')->toString();

        try {
            $account = DB::transaction(function () use ($request, $email, $nim, $ktmPath): Account {
                $rejectedAccounts = Account::query()
                    ->where('verification_status', 'rejected')
                    ->where(function ($query) use ($email, $nim): void {
                        $query->where('email', $email)
                            ->orWhere('nim', $nim);
                    })
                    ->orderBy('account_id')
                    ->lockForUpdate()
                    ->get();

                $attributes = [
                    'full_name' => $request->string('name')->trim()->toString(),
                    'email' => $email,
                    'phone_number' => $request->string('phone')->toString(),
                    'university' => $request->string('university')->trim()->toString(),
                    'nim' => $nim,
                    'ktm' => $ktmPath,
                    'password' => $request->string('password')->toString(),
                    'role' => 'student',
                    'verification_status' => 'pending',
                    'rejection_reason' => null,
                    'email_verified_at' => null,
                ];

                if ($rejectedAccounts->isEmpty()) {
                    return Account::create($attributes);
                }

                $oldKtmPaths = $rejectedAccounts
                    ->pluck('ktm')
                    ->filter(fn (mixed $path): bool => is_string($path) && str_starts_with($path, 'ktm/') && $path !== $ktmPath)
                    ->values()
                    ->all();

                /** @var Account $account */
                $account = $rejectedAccounts->shift();

                foreach ($rejectedAccounts as $extraRejected) {
                    $extraRejected->delete();
                }

                $account->fill($attributes);
                $account->save();

                DB::afterCommit(function () use ($oldKtmPaths): void {
                    foreach ($oldKtmPaths as $oldPath) {
                        StoredFile::deletePath($oldPath, ['local']);
                    }
                });

                return $account;
            });
        } catch (UniqueConstraintViolationException) {
            StoredFile::deletePath($ktmPath, ['local']);

            throw ValidationException::withMessages([
                'email' => 'Alamat email atau NIM ini sudah terdaftar.',
            ]);
        } catch (Throwable $exception) {
            StoredFile::deletePath($ktmPath, ['local']);

            throw $exception;
        }

        Auth::login($account);
        $request->session()->regenerate();

        return to_route('verification.notice')
            ->with(
                'success',
                'Registrasi berhasil dikirim! Data diri dan foto KTM kamu sedang diperiksa oleh Admin. Setelah disetujui, tautan verifikasi akan dikirim ke email kamu.'
            );
    }
}
