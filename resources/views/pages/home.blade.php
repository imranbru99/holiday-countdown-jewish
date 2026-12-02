@extends('layouts.app')

@section('title', 'Yomtovcount')

@section('content')
<section class="hero">
    <div class="wrap hero-inner">
        <p class="eyebrow">Judaism</p>
        <h1>Yomtovcount</h1>
        <p>Yomtovcount watches the next yom tov, the candle-lighting city, and what is still not cooked or learned.</p>
        <p>Hanukkah 5787 begins at sunset on Friday 4 December 2026 and ends at nightfall on Saturday 12 December 2026. Shabbat falls inside the festival. Candles follow local lighting times, and the work restriction of the festival week applies to Shabbat itself.</p>
        <div class="hero-ctas"><a class="btn btn-primary" href="/admin">Open Countdown</a></div>
        <ul><li><strong>Festival</strong> — recorded on each countdown row.</li><li><strong>Starts</strong> — recorded on each countdown row.</li><li><strong>Candle city</strong> — recorded on each countdown row.</li><li><strong>Days left</strong> — recorded on each countdown row.</li><li><strong>Ready</strong> — recorded on each countdown row.</li><li><strong>Still to cook</strong> — recorded on each countdown row.</li><li><strong>Preparation</strong> — recorded on each countdown row.</li></ul>
    </div>
</section>
@endsection
