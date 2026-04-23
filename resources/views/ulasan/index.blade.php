// resources/views/ulasan/index.blade.php
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Product Feedback - CYBERGEAR</title>
    <style>
        * { margin: 0; padding: 0; box-sizing: border-box; }
        body {
            background-color: #0d0d0d;
            color: #ffffff;
            font-family: 'Courier New', monospace;
        }

        /* Navbar */
        .navbar {
            display: flex;
            justify-content: space-between;
            align-items: center;
            padding: 16px 40px;
            border-bottom: 1px solid #1a1a1a;
        }
        .navbar .logo { color: #00e5ff; font-weight: bold; font-size: 18px; letter-spacing: 2px; }
        .nav-links { display: flex; gap: 30px; font-size: 13px; letter-spacing: 1px; }
        .nav-links a { color: #aaa; text-decoration: none; }
        .nav-icons { display: flex; gap: 16px; font-size: 18px; }

        /* Layout */
        .page-wrapper {
            display: flex;
            gap: 24px;
            padding: 40px;
            max-width: 1200px;
            margin: 0 auto;
        }
        .main-content { flex: 1; }
        .sidebar { width: 280px; display: flex; flex-direction: column; gap: 16px; }

        /* Header */
        .page-label { color: #00e5ff; font-size: 11px; letter-spacing: 2px; margin-bottom: 6px; }
        .page-title { font-size: 36px; font-weight: bold; letter-spacing: 3px; margin-bottom: 24px; }

        /* Review Card */
        .review-card {
            background: #111;
            border: 1px solid #1f1f1f;
            border-radius: 6px;
            padding: 24px;
            margin-bottom: 24px;
        }
        .product-info { display: flex; align-items: center; gap: 14px; margin-bottom: 20px; }
        .product-img { width: 50px; height: 50px; background: #1a1a1a; border-radius: 4px; }
        .product-name { font-weight: bold; font-size: 14px; letter-spacing: 1px; }
        .order-id { font-size: 11px; color: #555; margin-top: 2px; }

        /* Rating Stars */
        .rating-section { margin-bottom: 16px; }
        .rating-label { font-size: 11px; color: #555; letter-spacing: 1px; margin-bottom: 8px; }
        .stars { display: flex; gap: 4px; font-size: 20px; cursor: pointer; }
        .star { color: #333; }
        .star.active { color: #f5a623; }

        /* Verdict Tags */
        .verdict-section { margin-bottom: 20px; }
        .verdict-label { font-size: 11px; color: #555; letter-spacing: 1px; margin-bottom: 8px; }
        .verdict-tags { display: flex; gap: 10px; }
        .tag {
            padding: 4px 12px;
            border-radius: 3px;
            font-size: 11px;
            font-weight: bold;
            letter-spacing: 1px;
            cursor: pointer;
        }
        .tag.green { border: 1px solid #00e676; color: #00e676; }
        .tag.gray { border: 1px solid #555; color: #aaa; }
        .tag.active { background: #00e676; color: #000; }

        /* Textarea */
        .debrief-label { font-size: 11px; color: #555; letter-spacing: 1px; margin-bottom: 8px; }
        .debrief-textarea {
            width: 100%;
            height: 100px;
            background: #0d0d0d;
            border: 1px solid #333;
            border-radius: 4px;
            color: #aaa;
            padding: 12px;
            font-family: inherit;
            font-size: 13px;
            resize: none;
            margin-bottom: 20px;
        }
        .debrief-textarea:focus { outline: none; border-color: #00e5ff; }

        /* File Upload */
        .upload-label { font-size: 11px; color: #555; letter-spacing: 1px; margin-bottom: 8px; }
        .upload-area {
            border: 1px dashed #333;
            border-radius: 4px;
            padding: 30px;
            text-align: center;
            color: #444;
            font-size: 12px;
            cursor: pointer;
            margin-bottom: 20px;
        }
        .upload-area:hover { border-color: #00e5ff; }

        /* Submit Button */
        .submit-btn {
            display: block;
            margin: 0 auto;
            background: #00e5ff;
            color: #000;
            border: none;
            padding: 12px 40px;
            font-weight: bold;
            font-size: 13px;
            letter-spacing: 2px;
            cursor: pointer;
            border-radius: 3px;
        }
        .submit-btn:hover { background: #00b8d4; }

        /* Community Feedback */
        .section-title {
            font-size: 16px;
            font-weight: bold;
            letter-spacing: 2px;
            border-left: 3px solid #00e5ff;
            padding-left: 12px;
            margin-bottom: 16px;
        }
        .feedback-card {
            background: #111;
            border: 1px solid #1f1f1f;
            border-radius: 6px;
            padding: 20px;
            margin-bottom: 12px;
        }
        .reviewer-header { display: flex; justify-content: space-between; align-items: center; margin-bottom: 4px; }
        .reviewer-avatar {
            width: 36px; height: 36px;
            background: #00e5ff;
            border-radius: 50%;
            display: flex; align-items: center; justify-content: center;
            font-size: 12px; font-weight: bold; color: #000;
        }
        .reviewer-info { display: flex; align-items: center; gap: 12px; }
        .reviewer-name { font-size: 13px; font-weight: bold; letter-spacing: 1px; }
        .reviewer-badge { font-size: 10px; color: #555; }
        .reviewer-stars { color: #00e5ff; font-size: 14px; }
        .feedback-text { font-size: 13px; color: #aaa; line-height: 1.6; margin-top: 12px; }
        .feedback-img { width: 60px; height: 60px; background: #1a1a1a; border-radius: 4px; margin-top: 12px; }

        /* Sidebar */
        .sidebar-card {
            background: #111;
            border: 1px solid #1f1f1f;
            border-radius: 6px;
            padding: 16px;
        }
        .sidebar-title { font-size: 11px; color: #555; letter-spacing: 1px; margin-bottom: 12px; }
        .pending-item { display: flex; align-items: center; gap: 12px; padding: 10px 0; border-bottom: 1px solid #1a1a1a; }
        .pending-img { width: 44px; height: 44px; background: #1a1a1a; border-radius: 4px; }
        .pending-name { font-size: 12px; font-weight: bold; }
        .write-review-btn { font-size: 10px; color: #00e5ff; letter-spacing: 1px; cursor: pointer; margin-top: 2px; display: block; }

        /* Loyalty Card */
        .loyalty-card {
            background: linear-gradient(135deg, #00b8d4, #006064);
            border-radius: 6px;
            padding: 16px;
        }
        .loyalty-label { font-size: 10px; letter-spacing: 2px; margin-bottom: 4px; }
        .loyalty-title { font-size: 16px; font-weight: bold; letter-spacing: 1px; margin-bottom: 8px; }
        .loyalty-desc { font-size: 11px; margin-bottom: 14px; opacity: 0.85; }
        .learn-more-btn {
            background: #000;
            color: #fff;
            border: none;
            padding: 10px;
            width: 100%;
            font-weight: bold;
            font-size: 12px;
            letter-spacing: 1px;
            cursor: pointer;
            border-radius: 3px;
        }

        /* Progress */
        .impact-label { font-size: 10px; color: #555; letter-spacing: 1px; }
        .impact-value { font-size: 10px; color: #00e5ff; }
        .impact-bar-bg { background: #1a1a1a; border-radius: 10px; height: 6px; margin: 8px 0; }
        .impact-bar-fill { background: #00e676; height: 6px; border-radius: 10px; width: 60%; }
        .impact-sub { font-size: 10px; color: #444; }
    </style>
</head>
<body>

{{-- Navbar --}}
<nav class="navbar">
    <div class="logo">CYBERGEAR</div>
    <div class="nav-links">
        <a href="#">GEAR</a>
        <a href="#">COMPONENTS</a>
        <a href="#">LAPTOPS</a>
        <a href="#">DESKTOPS</a>
    </div>
    <div class="nav-icons">🛒 🔔 👤</div>
</nav>

<div class="page-wrapper">

    {{-- MAIN CONTENT --}}
    <div class="main-content">
        <p class="page-label">OPERATIONAL LOGS</p>
        <h1 class="page-title">PRODUCT FEEDBACK</h1>

        {{-- Form Ulasan --}}
        @if(session('success'))
            <div style="background:#00e676;color:#000;padding:12px;border-radius:4px;margin-bottom:16px;font-weight:bold;">
                {{ session('success') }}
            </div>
        @endif

        <div class="review-card">
            <div class="product-info">
                <div class="product-img"></div>
                <div>
                    <div class="product-name">{{ $produk->namaproduk ?? 'TITAN-X MECHANICAL KEYBOARD' }}</div>
                    <div class="order-id">ORDER #{{ $pesanan->IDpesanan ?? 'CG-9921-X' }}</div>
                </div>
            </div>

            <form action="{{ route('reviews.store', $produk->id ?? 1) }}" method="POST" enctype="multipart/form-data">
                @csrf
                <input type="hidden" name="IDpesanan" value="{{ $pesanan->IDpesanan ?? '' }}">
                <input type="hidden" name="customerID" value="{{ auth()->id() ?? '' }}">
                <input type="hidden" name="nama" value="{{ auth()->user()->nama ?? 'User' }}">
                <input type="hidden" name="namaproduk" value="{{ $produk->namaproduk ?? '' }}">

                {{-- Rating Bintang --}}
                <div class="rating-section">
                    <div class="rating-label">TACTICAL RATING</div>
                    <div class="stars" id="starContainer">
                        @for($i = 1; $i <= 5; $i++)
                            <span class="star" data-value="{{ $i }}" onclick="setRating({{ $i }})">★</span>
                        @endfor
                    </div>
                    <input type="hidden" name="rating" id="ratingInput" value="5">
                </div>

                {{-- Verdict Tags --}}
                <div class="verdict-section">
                    <div class="verdict-label">PRODUCT VERDICT</div>
                    <div class="verdict-tags">
                        <span class="tag green active" onclick="selectTag(this)">EXCELLENT LURKER</span>
                        <span class="tag gray" onclick="selectTag(this)">DURABILITY TESTED</span>
                    </div>
                </div>

                {{-- Detailed Debrief --}}
                <div class="debrief-label">DETAILED DEBRIEF</div>
                <textarea
                    class="debrief-textarea"
                    name="isi_ulasan"
                    placeholder="Share your combat experience with this gear..."
                    required
                >{{ old('isi_ulasan') }}</textarea>

                @error('isi_ulasan')
                    <div style="color:#ff5252;font-size:12px;margin-top:-16px;margin-bottom:12px;">{{ $message }}</div>
                @enderror

                {{-- Upload Foto --}}
                <div class="upload-label">VISUAL EVIDENCE</div>
                <div class="upload-area" onclick="document.getElementById('fotoInput').click()">
                    📷 DRAG & DROP GEAR PHOTOS
                    <input type="file" id="fotoInput" name="foto" accept="image/*" style="display:none;" onchange="previewFoto(this)">
                </div>
                <div id="fotoPreview" style="display:none; margin-bottom:16px;">
                    <img id="previewImg" src="" alt="Preview" style="max-width:100px;border-radius:4px;">
                </div>

                {{-- Submit --}}
                <button type="submit" class="submit-btn">TRANSMIT REVIEW</button>
            </form>
        </div>

        {{-- Community Feedback --}}
        <div class="section-title">COMMUNITY FEEDBACK</div>

        @forelse($ulasan as $item)
        <div class="feedback-card">
            <div class="reviewer-header">
                <div class="reviewer-info">
                    <div class="reviewer-avatar">{{ strtoupper(substr($item->nama, 0, 2)) }}</div>
                    <div>
                        <div class="reviewer-name">{{ strtoupper($item->nama) }}</div>
                        <div class="reviewer-badge">VERIFIED OPERATOR • {{ $item->created_at->diffForHumans() }}</div>
                    </div>
                </div>
                <div class="reviewer-stars">
                    @for($i = 1; $i <= 5; $i++)
                        <span style="color: {{ $i <= $item->rating ? '#00e5ff' : '#333' }}">★</span>
                    @endfor
                </div>
            </div>
            <div class="feedback-text">{{ $item->isi_ulasan }}</div>
            @if($item->foto)
                <img src="{{ asset('storage/'.$item->foto) }}" class="feedback-img" alt="Review Photo">
            @endif
        </div>
        @empty
        <div style="color:#555;font-size:13px;padding:20px 0;">Belum ada ulasan untuk produk ini.</div>
        @endforelse
    </div>

    {{-- SIDEBAR --}}
    <div class="sidebar">

        {{-- Pending Reviews --}}
        <div class="sidebar-card">
            <div class="sidebar-title">PENDING REVIEWS</div>
            @forelse($pendingReviews ?? [] as $pending)
            <div class="pending-item">
                <div class="pending-img"></div>
                <div>
                    <div class="pending-name">{{ strtoupper($pending->namaproduk) }}</div>
                    <span class="write-review-btn">WRITE REVIEW</span>
                </div>
            </div>
            @empty
            <div style="color:#555;font-size:12px;">Tidak ada ulasan tertunda.</div>
            @endforelse
        </div>

        {{-- Loyalty Program --}}
        <div class="loyalty-card">
            <div class="loyalty-label">LOYALTY PROGRAM</div>
            <div class="loyalty-title">EARN GEAR-CREDITS</div>
            <div class="loyalty-desc">Submit verified reviews with photos to earn 500 Gear-Credits toward your next hardware upgrade.</div>
            <button class="learn-more-btn">LEARN MORE</button>
        </div>

        {{-- Impact Progress --}}
        <div class="sidebar-card">
            <div style="display:flex;justify-content:space-between;margin-bottom:4px;">
                <span class="impact-label">YOUR IMPACT</span>
                <span class="impact-value">LEVEL 12 OPERATOR</span>
            </div>
            <div class="impact-bar-bg">
                <div class="impact-bar-fill"></div>
            </div>
            <div style="display:flex;justify-content:space-between;">
                <span class="impact-sub">8 MORE REVIEWS UNTIL VETERAN STATUS</span>
                <span class="impact-sub">12/20</span>
            </div>
        </div>
    </div>
</div>

{{-- JavaScript untuk interaktivitas --}}
<script>
    // Star Rating
    function setRating(value) {
        document.getElementById('ratingInput').value = value;
        const stars = document.querySelectorAll('.star');
        stars.forEach((star, index) => {
            star.classList.toggle('active', index < value);
        });
    }

    // Inisialisasi rating default = 5
    setRating(5);

    // Verdict Tag Toggle
    function selectTag(el) {
        document.querySelectorAll('.verdict-tags .tag').forEach(t => {
            t.classList.remove('active');
            if (t.classList.contains('green')) t.style.background = 'transparent';
        });
        el.classList.add('active');
        if (el.classList.contains('green')) el.style.background = '#00e676';
    }

    // Preview Foto
    function previewFoto(input) {
        if (input.files && input.files[0]) {
            const reader = new FileReader();
            reader.onload = e => {
                document.getElementById('previewImg').src = e.target.result;
                document.getElementById('fotoPreview').style.display = 'block';
            };
            reader.readAsDataURL(input.files[0]);
        }
    }
</script>

</body>
</html>