<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <title>Simple Pricing</title>

    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body>

    <div class="hero">
        <h1>Simple Pricing!</h1>

        <p>
            The most advanced customer support tools with a simple
            and affordable pricing. And you can always try for 30 days,
            free!
        </p>
    </div>

    <div class="pricing-container">

        <div class="card" onclick="selectcard(this)">
            <div class="card-header">
                BASIC
            </div>

            <div class="price">
                <span>$</span>
                <h2>4</h2>
                <small>/month</small>
            </div>

            <ul class="features">
                <li>10 Projects</li>
                <li>10 Pages</li>
                <li>100 Mb Disk Space</li>
            </ul>

            <button class="btn" onclick="showNotification(event)">
                BUY NOW
            </button>
        </div>

        <div class="card">
            <div class="card-header standard">
                <span>STANDARD</span>
                <small>Save 15%</small>
            </div>

            <div class="price">
                <span>$</span>
                <h2>8</h2>
                <small>/month</small>
            </div>

            <ul class="features">
                <li>20 Projects</li>
                <li>20 Pages</li>
                <li>200 Mb Disk Space</li>
            </ul>

            <button class="btn" onclick="showNotification(event)">
                BUY NOW
            </button>
        </div>

        <div class="card">
            <div class="card-header standard">
                <span>ADVANCED</span>
            </div>

            <div class="price">
                <span>$</span>
                <h2>12</h2>
                <small>/month</small>
            </div>

            <ul class="features">
                <li>40 Projects</li>
                <li>40 Pages</li>
                <li>500 Mb Disk Space</li>
            </ul>

            <button class="btn">
                BUY NOW
            </button>
        </div>
    </div>

    <div class="faq">
        <h2>Frequently Asked Questions</h2>
        <div class="faq-container">
            <div class="faq-item">
                <h4>How does free trial work?</h4>
                <p>You can try our service for free for 30 days. No credit card required. Just sign up and you'll have full access to all features during the trial period.</p>
            </div>

            <div class="faq-item">
                <h4>Can I cancel anytime?</h4>
                <p>Yes, you can cancel your subscription at any time. We offer a 30-day money-back guarantee, so if you're not satisfied with our service, you can get a full refund within the first 30 days of your subscription.</p>
            </div>
        </div>
    </div>

    <div id="notification" class="notification">
        <p>Purchase successful!</p>
    </div>

</body>
</html>

