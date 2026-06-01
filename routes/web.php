<?php

use App\Models\User;
use App\Models\Receipt;
use App\Http\Controllers\PaymentReturnController;
use App\Http\Controllers\ReceiptPdfController;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Password;
use Illuminate\Support\Facades\Route;
use Illuminate\Validation\ValidationException;
use Illuminate\Validation\Rules\Password as PasswordRule;

Route::get('/', function () {
    return view('welcome');
});

Route::get('/login', function () {
    return view('auth.login');
})->name('login');

Route::post('/login', function (Request $request) {
    if (Auth::check()) {
        Auth::logout();

        $request->session()->invalidate();
        $request->session()->regenerateToken();
    }

    $credentials = $request->validate([
        'email' => ['required', 'email'],
        'password' => ['required', 'string'],
    ]);

    if (! Auth::attempt($credentials, $request->boolean('remember'))) {
        throw ValidationException::withMessages([
            'email' => 'The provided credentials do not match our records.',
        ]);
    }

    $request->session()->regenerate();

    $user = $request->user();

    if ($user->status !== 'active' && ! ($user->role === 'landlord' && $user->status === 'pending')) {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        throw ValidationException::withMessages([
            'email' => 'Your account is not active yet. Please contact support.',
        ]);
    }

    return redirect()->intended(match ($user->role) {
        'admin' => '/admin',
        'landlord' => '/landlord',
        'tenant' => '/tenant',
        default => '/',
    });
})->middleware('throttle:10,1')->name('login.store');

Route::post('/logout', function (Request $request) {
    Auth::logout();

    $request->session()->invalidate();
    $request->session()->regenerateToken();

    return redirect('/');
})->middleware('auth')->name('logout');

Route::get('/signup', function () {
    return view('auth.signup', [
        'title' => 'Create a landlord account',
        'roleLabel' => 'Landlord',
        'headline' => 'Apply for landlord access to manage your rental properties.',
        'description' => 'Landlords can register from the web system. After admin approval, they can manage properties, units, tenants, invoices, complaints, and notices.',
        'formNote' => 'Tenant accounts are invitation-based and are created through landlords. Public signup is only for landlords.',
        'action' => route('signup.store'),
        'loginUrl' => route('login'),
    ]);
})->name('signup');

Route::post('/signup', function (Request $request) {
    if (Auth::check()) {
        Auth::logout();

        $request->session()->invalidate();
        $request->session()->regenerateToken();
    }

    $data = $request->validate([
        'name' => ['required', 'string', 'max:255'],
        'email' => ['required', 'string', 'lowercase', 'email', 'max:255', 'unique:users,email'],
        'phone' => ['nullable', 'string', 'max:255'],
        'password' => ['required', 'confirmed', PasswordRule::defaults()],
    ]);

    $user = User::create([
        'name' => $data['name'],
        'email' => $data['email'],
        'phone' => $data['phone'] ?? null,
        'password' => Hash::make($data['password']),
        'role' => 'landlord',
        'status' => 'pending',
    ]);

    Auth::login($user);

    $request->session()->regenerate();

    return redirect('/landlord');
})->middleware('throttle:5,1')->name('signup.store');

Route::redirect('/signup/landlord', '/signup')->name('signup.landlord');
Route::redirect('/signup/tenant', '/login')->name('signup.tenant');
Route::redirect('/landlord/occupancy-report', '/landlord');
Route::redirect('/landlord/revenue-report', '/landlord');
Route::redirect('/landlord/reports', '/landlord');

Route::get('/tenant/invitation/{token}', function (Request $request, string $token) {
    return view('auth.accept-tenant-invitation-inline', [
        'token' => $token,
        'email' => $request->query('email'),
    ]);
})->name('tenant.invitation.accept');

Route::post('/tenant/invitation', function (Request $request) {
    $data = $request->validate([
        'token' => ['required', 'string'],
        'email' => ['required', 'email'],
        'password' => ['required', 'confirmed', PasswordRule::defaults()],
    ]);

    $status = Password::broker()->reset($data, function (User $user, string $password) {
        $user->forceFill([
            'password' => Hash::make($password),
            'email_verified_at' => now(),
        ])->save();
    });

    if ($status !== Password::PASSWORD_RESET) {
        throw ValidationException::withMessages([
            'email' => __($status),
        ]);
    }

    Auth::login(User::query()->where('email', $data['email'])->firstOrFail());
    $request->session()->regenerate();

    return redirect('/tenant');
})->middleware('throttle:10,1')->name('tenant.invitation.store');

Route::get('/payments/flutterwave/return', PaymentReturnController::class)->name('payments.return');

Route::get('/tenant/receipts/{receipt}/print', function (Receipt $receipt) {
    abort_unless($receipt->payment?->tenant_id === auth()->id(), 404);

    return view('receipts.print', [
        'receipt' => $receipt->load('payment.tenant', 'payment.invoice.unit.property'),
    ]);
})->middleware('auth')->name('tenant.receipts.print');

Route::get('/tenant/receipts/{receipt}/pdf', ReceiptPdfController::class)
    ->middleware('auth')
    ->name('tenant.receipts.pdf');
