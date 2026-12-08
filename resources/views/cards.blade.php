@extends('layouts.dashboard')

@section('title', 'My Cards')
@section('page_title', 'MY CARDS')

@section('content')
    <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 2rem;">
        <h2 class="mono" style="margin: 0; color: var(--primary);">YOUR CARDS</h2>
        <form action="{{ route('cards.request') }}" method="POST">
            @csrf
            <button type="submit" class="cyber-btn" style="background: var(--primary); color: black;">
                <i class="fa-solid fa-plus" style="margin-right: 10px;"></i> GET NEW CARD
            </button>
        </form>
    </div>

    <style>
        .card-container {
            perspective: 1000px;
            cursor: pointer;
            height: 220px;
        }

        .card-inner {
            position: relative;
            width: 100%;
            height: 100%;
            transition: transform 0.6s cubic-bezier(0.4, 0, 0.2, 1);
            transform-style: preserve-3d;
        }

        .card-container.flipped .card-inner {
            transform: rotateY(180deg);
        }

        .card-front, .card-back {
            position: absolute;
            width: 100%;
            height: 100%;
            backface-visibility: hidden;
            display: flex;
            flex-direction: column;
            padding: 2rem;
            border: 1px solid var(--border);
        }

        .card-front {
            z-index: 2;
            background: linear-gradient(135deg, var(--bg-surface) 0%, #1a1a1a 100%);
        }

        .card-back {
            transform: rotateY(180deg);
            background: #0a0a0a;
            justify-content: center;
        }

        .masked-data {
            filter: blur(8px);
            transition: 0.3s;
        }

        .card-container.revealed .masked-data {
            filter: blur(0);
        }

        .frozen-card {
            filter: grayscale(1) brightness(0.5);
        }
    </style>

    @if(Auth::user()->cards->count() > 0)
        <div style="display: flex; flex-direction: column; gap: 3rem;">
            @foreach(Auth::user()->cards as $card)
                <div class="stat-card" style="padding: 2.5rem;">
                    <div style="display: grid; grid-template-columns: 1.5fr 1fr; gap: 3rem; align-items: start;">
                        <!-- Card Visual -->
                        <div>
                            <div class="card-container" id="card-{{ $card->id }}" onclick="this.classList.toggle('flipped')">
                                <div class="card-inner">
                                    <!-- Front -->
                                    <div class="card-face card-front {{ $card->status === 'FROZEN' ? 'frozen-card' : '' }}">
                                        <div style="display: flex; justify-content: space-between; align-items: flex-start; margin-bottom: 3rem;">
                                            <div style="font-size: 1.5rem; font-weight: bold; letter-spacing: 2px;">QPAY_CORE</div>
                                            <i class="fa-solid fa-microchip" style="font-size: 2rem; color: #ffd700;"></i>
                                        </div>
                                        <div class="card-number {{ $card->status === 'FROZEN' ? 'blurred' : '' }} masked-data" style="font-size: 1.8rem; letter-spacing: 4px; margin-bottom: 2rem;">
                                            {{ $card->card_number }}
                                        </div>
                                        <div style="display: flex; justify-content: space-between; align-items: flex-end;">
                                            <div>
                                                <div class="mono" style="font-size: 0.6rem; opacity: 0.6; margin-bottom: 0.2rem;">CARD HOLDER</div>
                                                <div style="text-transform: uppercase; letter-spacing: 1px;">{{ Auth::user()->name }}</div>
                                            </div>
                                            <div>
                                                <div class="mono" style="font-size: 0.6rem; opacity: 0.6; margin-bottom: 0.2rem;">EXPIRES</div>
                                                <div class="masked-data">{{ $card->expiry }}</div>
                                            </div>
                                            <i class="fa-brands fa-cc-mastercard" style="font-size: 2.5rem; opacity: 0.8;"></i>
                                        </div>
                                    </div>
                                    <!-- Back -->
                                    <div class="card-face card-back">
                                        <div style="background: #000; height: 50px; width: 100%; margin-top: 2rem;"></div>
                                        <div style="padding: 2rem;">
                                            <div style="background: #fff; color: #000; padding: 0.5rem 1rem; text-align: right; font-weight: bold; font-family: 'JetBrains Mono', monospace;">
                                                CVV: {{ $card->cvv }}
                                            </div>
                                            <p class="mono" style="font-size: 0.5rem; margin-top: 1rem; opacity: 0.5;">
                                                THIS VIRTUAL CARD IS PROPERTY OF QPAY NETWORK. DO NOT SHARE THESE NUMBERS.
                                            </p>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <p class="mono" style="text-align: center; font-size: 0.6rem; margin-top: 1rem; color: var(--text-dim);">[ CLICK CARD TO SEE CVV ]</p>
                        </div>

                        <!-- Card Controls -->
                        <div>
                            <h3 style="margin-bottom: 1.5rem; font-size: 1rem;">CARD SETTINGS</h3>
                            
                            <div style="display: flex; flex-direction: column; gap: 1rem;">
                                <div style="display: flex; justify-content: space-between; align-items: center; padding: 1rem; background: #0a0a0a; border: 1px solid #111;">
                                    <span class="mono" style="font-size: 0.75rem;">CARD STATUS</span>
                                    <span class="mono" style="font-size: 0.75rem; color: {{ $card->status === 'ACTIVE' ? '#00ff9d' : '#ff3e3e' }};">
                                        [{{ $card->status }}]
                                    </span>
                                </div>

                                <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 1rem;">
                                    <form action="{{ route('cards.freeze', $card) }}" method="POST">
                                        @csrf
                                        <button type="submit" class="cyber-btn" style="width: 100%; justify-content: center; background: {{ $card->status === 'FROZEN' ? 'var(--primary)' : 'transparent' }}; color: {{ $card->status === 'FROZEN' ? 'black' : 'white' }};">
                                            <i class="fa-solid fa-snowflake" style="margin-right: 8px;"></i> {{ $card->status === 'FROZEN' ? 'UNFREEZE' : 'FREEZE' }}
                                        </button>
                                    </form>
                                    <form action="{{ route('cards.block', $card) }}" method="POST">
                                        @csrf
                                        <button type="submit" class="cyber-btn" style="width: 100%; justify-content: center; color: #ff3e3e; border-color: #ff3e3e;">
                                            <i class="fa-solid fa-ban" style="margin-right: 8px;"></i> BLOCK
                                        </button>
                                    </form>
                                </div>

                                <button onclick="event.stopPropagation(); document.getElementById('pinModal-{{ $card->id }}').style.display='flex'" class="cyber-btn" style="width: 100%; justify-content: center;">
                                    <i class="fa-solid fa-key" style="margin-right: 8px;"></i> CHANGE PIN
                                </button>

                                <button onclick="event.stopPropagation(); document.getElementById('card-{{ $card->id }}').classList.toggle('revealed')" class="cyber-btn" style="width: 100%; justify-content: center;">
                                    <i class="fa-solid fa-eye-slash" style="margin-right: 8px;"></i> HIDE NUMBERS
                                </button>
                            </div>

                            <!-- PIN Modal -->
                            <div id="pinModal-{{ $card->id }}" style="display: none; position: fixed; inset: 0; background: rgba(0,0,0,0.9); z-index: 2000; align-items: center; justify-content: center; backdrop-filter: blur(10px);">
                                <div class="stat-card" style="width: 100%; max-width: 400px; position: relative;">
                                    <button onclick="document.getElementById('pinModal-{{ $card->id }}').style.display='none'" style="position: absolute; top: 1.5rem; right: 1.5rem; background: none; border: none; color: #666; cursor: pointer; font-size: 1.5rem;">&times;</button>
                                    <h3 style="margin-bottom: 2rem;">UPDATE CARD PIN</h3>
                                    <form action="{{ route('cards.pin', $card) }}" method="POST">
                                        @csrf
                                        <div style="margin-bottom: 1.5rem;">
                                            <label class="mono" style="display: block; font-size: 0.7rem; color: var(--text-dim); margin-bottom: 0.5rem;">NEW 4-DIGIT PIN</label>
                                            <input type="password" name="pin" maxlength="4" placeholder="****" style="width: 100%; padding: 1rem; background: #000; border: 1px solid #333; color: #fff; text-align: center; font-size: 1.5rem; letter-spacing: 10px;" required>
                                        </div>
                                        <button type="submit" class="cyber-btn" style="width: 100%; justify-content: center;">SAVE NEW PIN</button>
                                    </form>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            @endforeach
        </div>
    @else
        <div class="stat-card" style="text-align: center; padding: 5rem 0;">
            <i class="fa-solid fa-credit-card" style="font-size: 4rem; color: #111; margin-bottom: 2rem;"></i>
            <h3 class="mono">NO CARDS FOUND</h3>
            <p style="color: var(--text-dim); margin-bottom: 2rem;">You don't have any virtual cards yet.</p>
            <form action="{{ route('cards.request') }}" method="POST">
                @csrf
                <button type="submit" class="cyber-btn" style="background: var(--primary); color: black;">
                    GET YOUR FIRST CARD
                </button>
            </form>
        </div>
    @endif

    <script>
        function toggleBlur(cardId) {
            const cardEl = document.getElementById('card-' + cardId);
            cardEl.classList.toggle('revealed');
        }
    </script>
@endsection
