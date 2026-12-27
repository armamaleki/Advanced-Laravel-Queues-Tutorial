@extends('components.layouts.home-layout')
@section('title', 'ارسال ایمیل گروهی')

@section('content')

    <div class="mb-8">
        <h2 class="text-2xl font-bold text-white">
            ارسال ایمیل گروهی
        </h2>

        <p class="mt-2 text-sm text-slate-400">
            ارسال ایمیل به کمک سیستم Queue لاراول
        </p>
    </div>

    <div class="rounded-2xl border border-white/10 bg-slate-900 p-6 shadow-xl">

        <form action="{{route('email.send')}}" method="POST">
            @csrf

            <label for="emails" class="mb-3 block text-sm font-medium text-slate-200">
                لیست ایمیل‌ها
            </label>


            <textarea
                name="emails"
                id="emails"
                rows="9"
                placeholder="some email"
                class="w-full resize-y rounded-xl border border-white/10 bg-slate-950 px-4 py-4 text-left text-sm leading-8 text-white placeholder:text-slate-600 focus:border-violet-500 focus:outline-none focus:ring-2 focus:ring-violet-500/20"
                dir="ltr"
                required
            >user1@example.com
user2@example.com
user3@example.com
user4@example.com
user5@example.com
user6@example.com
user7@example.com
user8@example.com
user9@example.com
user10@example.com
user11@example.com
user12@example.com
user13@example.com
user14@example.com
user15@example.com
user16@example.com
user17@example.com
user18@example.com
user19@example.com
user20@example.com
user21@example.com
user22@example.com
user23@example.com
user24@example.com
user25@example.com
user26@example.com
user27@example.com
user28@example.com
user29@example.com
user30@example.com
user31@example.com
user32@example.com
user33@example.com
user34@example.com
user35@example.com
user36@example.com
user37@example.com
user38@example.com
user39@example.com
user40@example.com
user41@example.com
user42@example.com
user43@example.com
user44@example.com
user45@example.com
user46@example.com
user47@example.com
user48@example.com
user49@example.com
user50@example.com
user51@example.com
user52@example.com
user53@example.com
user54@example.com
user55@example.com
user56@example.com
user57@example.com
user58@example.com
user59@example.com
user60@example.com
user61@example.com
user62@example.com
user63@example.com
user64@example.com
user65@example.com
user66@example.com
user67@example.com
user68@example.com
user69@example.com
user70@example.com
user71@example.com
user72@example.com
user73@example.com
user74@example.com
user75@example.com
user76@example.com
user77@example.com
user78@example.com
user79@example.com
user80@example.com
user81@example.com
user82@example.com
user83@example.com
user84@example.com
user85@example.com
user86@example.com
user87@example.com
user88@example.com
user89@example.com
user90@example.com
user91@example.com
user92@example.com
user93@example.com
user94@example.com
user95@example.com
user96@example.com
user97@example.com
user98@example.com
user99@example.com
user100@example.com</textarea>


            @error('emails')
            <p class="mt-2 text-sm text-red-400">
                {{ $message }}
            </p>
            @enderror

            <button
                type="submit"
                class="mt-5 flex w-full items-center justify-center gap-2 rounded-xl bg-violet-600 px-5 py-3 font-semibold text-white transition hover:bg-violet-500 focus:outline-none focus:ring-2 focus:ring-violet-400 focus:ring-offset-2 focus:ring-offset-slate-900"
            >
                <span>ارسال ایمیل‌ها</span>
            </button>

        </form>

    </div>

@endsection
