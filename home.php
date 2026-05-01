<?php 
require_once 'config/db.php';
$name="welcome"; 
$hotels = $conn->query("SELECT * FROM hotels ORDER BY id DESC LIMIT 6");
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Grand Horizon | Luxury Experience</title>

<link href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@400;600&family=Poppins:wght@300;400;500&display=swap" rel="stylesheet">

<style>
*{margin:0;padding:0;box-sizing:border-box;}
body{font-family:'Poppins',sans-serif;color:#333;background:#fff;}

/* HERO */
.hero{
    height:95vh;
    background:url('https://images.unsplash.com/photo-1566073771259-6a8506099945?auto=format&fit=crop&w=1600&q=80') center/cover no-repeat;
    position:relative;
    display:flex;
    align-items:center;
    justify-content:center;
    text-align:center;
    color:white;
}
.hero::after{
    content:"";
    position:absolute;
    width:100%;height:100%;
    background:rgba(0,0,0,0.5);
}
.hero-content{position:relative;z-index:2;}
.hero h1{
    font-family:'Playfair Display',serif;
    font-size:4rem;
}
.hero p{margin:20px 0;letter-spacing:3px;}
.btn{
    display:inline-block;
    padding:14px 40px;
    background:#c9a227;
    color:white;
    text-decoration:none;
    font-size:0.85rem;
}

/* GENERAL SECTION */
.section{padding:100px 8%;}
.section h2{
    font-family:'Playfair Display',serif;
    font-size:2.5rem;
    margin-bottom:20px;
}
.gold{color:#c9a227;letter-spacing:2px;font-size:0.9rem;}

.flex{
    display:flex;
    flex-wrap:wrap;
    gap:50px;
    align-items:center;
}

.flex img{
    width:100%;
    max-width:500px;
    border-radius:5px;
}

/* ROOMS */
.rooms{
    display:flex;
    flex-wrap:wrap;
    gap:30px;
    justify-content:center;
}
.room{
    width:320px;
    box-shadow:0 10px 25px rgba(0,0,0,0.08);
}
.room img{
    width:100%;
    height:220px;
    object-fit:cover;
}
.room div{padding:20px;}

/* STAFF */
.staff-section{
    background:#f9f9f9;
}
.staff{
    display:flex;
    flex-wrap:wrap;
    gap:40px;
    justify-content:center;
}
.staff-member{
    width:250px;
    text-align:center;
}
.staff-member img{
    width:250px;
    height:300px;
    object-fit:cover;
    border-radius:5px;
    margin-bottom:15px;
}

/* GALLERY */
.gallery{
    display:grid;
    grid-template-columns:repeat(auto-fit,minmax(250px,1fr));
    gap:15px;
}
.gallery img{
    width:100%;
    height:250px;
    object-fit:cover;
}

/* CTA */
.cta{
    background:#c9a227;
    color:white;
    text-align:center;
    padding:80px 10%;
}

footer{
    background:#111;
    color:#aaa;
    text-align:center;
    padding:40px;
}

@media(max-width:768px){
.hero h1{font-size:2.2rem;}
}
</style>
</head>

<body>

<?php include 'includes/nav.php'; ?>

<!-- HERO -->
<section class="hero">
    <div class="hero-content">
        <h1>Welcome To Grand Horizon</h1>
        <p>LUXURY • COMFORT • SECURITY</p>
        <a href="#" class="btn">BOOK YOUR STAY</a>
    </div>
</section>

<!-- ABOUT -->
<section class="section">
    <div class="flex">
        <div>
            <span class="gold">ABOUT US</span>
            <h2>Experience True Hospitality</h2>
            <p>
                Grand Horizon Hotel offers premium rooms, fine dining, and world-class services.
                Located in a prime area, we ensure comfort, security, and elegance for every guest.
            </p>
        </div>
        <div>
            <img src="https://images.unsplash.com/photo-1582719478250-c89cae4dc85b?auto=format&fit=crop&w=900&q=80">
        </div>
    </div>
</section>

<!-- HOTELS LIST -->
<section class="section" id="hotels">
    <h2 style="text-align:center;">Our Partner Hotels</h2>
    <p style="text-align:center; color:#666; margin-bottom:30px;">Discover luxury stays across different cities.</p>
    <div class="rooms">
        <?php if ($hotels && $hotels->num_rows > 0): ?>
            <?php while($h = $hotels->fetch_assoc()): ?>
            <div class="room">
                <img src="https://images.unsplash.com/photo-1551882547-ff40c63fe5fa?auto=format&fit=crop&w=800&q=80">
                <div>
                    <h3><?= htmlspecialchars($h['name']) ?></h3>
                    <p style="color:#c9a227; font-weight:bold; font-size:0.9rem; margin:5px 0;">📍 <?= htmlspecialchars($h['city']) ?></p>
                    <p style="font-size:0.85rem; color:#666; margin-bottom:15px;"><?= htmlspecialchars(substr($h['address'], 0, 60)) ?>...</p>
                    <a href="user_book.php?hotel_id=<?= $h['id'] ?>" class="btn" style="padding:10px 20px; font-size:0.8rem;">VIEW ROOMS</a>
                </div>
            </div>
            <?php endwhile; ?>
        <?php else: ?>
            <p>No hotels available at the moment.</p>
        <?php endif; ?>
    </div>
</section>

<!-- STAFF -->
<section class="section staff-section">
    <h2 style="text-align:center;">Meet Our Professional Team</h2>
    <div class="staff">

        <div class="staff-member">
            <img src="https://images.unsplash.com/photo-1603415526960-f8f0c1f6f52f?auto=format&fit=crop&w=800&q=80">
            <h4>Ahmed Hassan</h4>
            <p>General Manager</p>
        </div>

        <div class="staff-member">
            <img src="https://images.unsplash.com/photo-1589571894960-20bbe2828d0a?auto=format&fit=crop&w=800&q=80">
            <h4>Fatima Ali</h4>
            <p>Front Office Manager</p>
        </div>

        <div class="staff-member">
            <img src="https://images.unsplash.com/photo-1595152772835-219674b2a8a6?auto=format&fit=crop&w=800&q=80">
            <h4>Michael David</h4>
            <p>Head Chef</p>
        </div>

    </div>
</section>

<!-- GALLERY -->
<section class="section">
    <h2 style="text-align:center;">Hotel Gallery</h2>
    <div class="gallery">
        <img src="https://images.unsplash.com/photo-1522708323590-d24dbb6b0267?auto=format&fit=crop&w=800&q=80">
        <img src="https://images.unsplash.com/photo-1551882547-ff40c63fe5fa?auto=format&fit=crop&w=800&q=80">
        <img src="https://images.unsplash.com/photo-1542314831-068cd1dbfeeb?auto=format&fit=crop&w=800&q=80">
        <img src="https://images.unsplash.com/photo-1501117716987-c8e1ecb210f7?auto=format&fit=crop&w=800&q=80">
    </div>
</section>

<!-- CTA -->
<section class="cta">
    <h2>Book Your Luxury Stay Today</h2>
    <p style="margin:20px 0;">Experience premium comfort at affordable prices.</p>
    <a href="booking.php" class="btn" style="background:white;color:#c9a227;">BOOK NOW</a>
</section>

<footer>
© 2026 Grand Horizon Hotel. All Rights Reserved.
</footer>

</body>
</html>