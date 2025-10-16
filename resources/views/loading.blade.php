<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Loading - hellow world</title>
    <style>
        body { display:flex; align-items:center; justify-content:center; min-height:100vh; margin:0; font-family: 'Segoe UI', Arial, sans-serif; background:#1a1a1a; color:#fff; }
        .box { text-align:center; padding:3rem; border-radius:16px; background:#2a2a2a; box-shadow:0 8px 32px rgba(0,0,0,0.2); max-width:400px; width:90%; position:relative; overflow:hidden; } 
        .loader { width:60px; height:60px; border-radius:50%; border:4px solid #333; border-top-color:#f53003; animation:spin 1s linear infinite; margin:0 auto 1.5rem; }
        @keyframes spin { to { transform:rotate(360deg); } }
        @keyframes slideIn { from { transform:translateY(20px); opacity:0; } to { transform:translateY(0); opacity:1; } }
        .btn { display:inline-block; margin-top:1.5rem; padding:0.8rem 1.5rem; background:#f53003; color:#fff; border-radius:8px; text-decoration:none; transition:all 0.3s ease; }
        .btn:hover { background:#ff4019; transform:translateY(-2px); }
        .tagline { color:#888; margin:1rem 0; animation:slideIn 0.5s ease forwards; }
        .stats { display:flex; justify-content:center; gap:2rem; margin-top:2rem; }
        .stat { text-align:center; animation:slideIn 0.5s ease forwards; }
        .stat-number { font-size:1.5rem; font-weight:bold; color:#f53003; }
        .stat-label { font-size:0.875rem; color:#888; }
        .progress { width:100%; height:4px; background:#333; border-radius:2px; margin-top:2rem; overflow:hidden; }
        .progress-bar { width:0%; height:100%; background:#f53003; animation:loading 1.4s ease forwards; }
        @keyframes loading { to { width:100%; } }
    </style>
    <script>
        // Redirect after short delay
        setTimeout(function(){ window.location.href = '/welcome'; }, 1400);
    </script>
</head>
<body>
    <div class="box">
        <div class="loader" aria-hidden="true"></div>
        <h1 style="font-size: 2.5rem; margin-bottom: 0.5rem;">hellow world</h1>
        <p class="tagline">Welcome to My Creative Space</p>
        
        <div class="stats">
            <div class="stat">
                <div class="stat-number">3+</div>
                <div class="stat-label">Years Experience</div>
            </div>
            <div class="stat">
                <div class="stat-number">25+</div>
                <div class="stat-label">Projects</div>
            </div>
            <div class="stat">
                <div class="stat-number">100%</div>
                <div class="stat-label">Satisfaction</div>
            </div>
        </div>

        <div class="progress">
            <div class="progress-bar"></div>
        </div>
        
        <p style="margin-top: 1.5rem;">Loading your experience...</p>
        <a href="/welcome" class="btn">Enter Now</a>
    </div>
    
    <script>
        // Animate stats on load
        document.querySelectorAll('.stat').forEach((stat, index) => {
            stat.style.animationDelay = `${index * 0.2}s`;
        });
    </script>
</body>
</html>
