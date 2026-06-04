@php
$shopLinks = [
    ['text' => 'DIGITAL COMICS', 'img' => 'resources/img/buy-comics-digital-comics.png'],
    ['text' => 'DC MERCHANDISE', 'img' => 'resources/img/buy-comics-merchandise.png'],
    ['text' => 'SUBSCRIPTION', 'img' => 'resources/img/buy-comics-subscriptions.png'],
    ['text' => 'COMIC SHOP LOCATOR', 'img' => 'resources/img/buy-comics-shop-locator.png'],
    ['text' => 'DC POWER VISA', 'img' => 'resources/img/buy-dc-power-visa.svg'],
];
@endphp

<section class="shop-nav">
    <div class="container">
        <ul>
            @foreach($shopLinks as $link)
                <li>
                    <a href="#">
                        <img src="{{ Vite::asset($link['img']) }}" alt="{{ $link['text'] }}">
                        <span>{{ $link['text'] }}</span>
                    </a>
                </li>
            @endforeach
        </ul>
    </div>
</section>