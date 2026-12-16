<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreSubscriberRequest;
use App\Models\Subscriber;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Mail;

class SubscriberController extends Controller
{
    public function index()
    {
        return view('mailing');
    }

    public function sendCode(StoreSubscriberRequest $request)
    {
        $email = $request->validated('email');
        $code = (string) random_int(100000, 999999);

        session()->put('mailing_otp', [
            'email' => $email,
            'code_hash' => Hash::make($code),
            'expires_at' => now()->addMinutes(10)->timestamp,
            'attempts' => 0,
        ]);

        Mail::raw("Ваш код подтверждения подписки на .backstage magazine: {$code}\nКод действителен 10 минут.", function ($message) use ($email) {
            $message->to($email)->subject('Код подтверждения — .backstage magazine');
        });

        return redirect()->route('mailing.index')->with('info', 'Одноразовый 6-значный код отправлен на ' . $email);
    }

    public function verifyCode(Request $request)
    {
        $request->validate([
            'code' => ['required', 'digits:6'],
        ], [
            'code.required' => 'Введите 6-значный код из письма.',
            'code.digits' => 'Код должен состоять ровно из 6 цифр.',
        ]);

        $otp = session()->get('mailing_otp');

        if (!$otp) {
            return redirect()->route('mailing.index')->withErrors(['email' => 'Сессия подтверждения истекла. Запросите код заново.']);
        }

        if (now()->timestamp > $otp['expires_at']) {
            session()->forget('mailing_otp');
            return redirect()->route('mailing.index')->withErrors(['email' => 'Срок действия кода истёк. Запросите новый код.']);
        }

        if ($otp['attempts'] >= 5) {
            session()->forget('mailing_otp');
            return redirect()->route('mailing.index')->withErrors(['email' => 'Превышено число попыток ввода кода. Запросите новый.']);
        }

        if (!Hash::check($request->input('code'), $otp['code_hash'])) {
            $otp['attempts']++;
            session()->put('mailing_otp', $otp);
            return back()->withErrors(['code' => 'Неверный код подтверждения. Осталось попыток: ' . (5 - $otp['attempts'])]);
        }

        Subscriber::firstOrCreate(['email' => $otp['email']]);
        session()->forget('mailing_otp');

        return redirect()->route('mailing.index')->with('success', 'Почта подтверждена! Вы успешно подписались на рассылку.');
    }

    public function reset()
    {
        session()->forget('mailing_otp');
        return redirect()->route('mailing.index');
    }
}
