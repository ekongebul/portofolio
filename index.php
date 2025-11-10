<?php
include 'includes/config.php';
include 'includes/header.php';

$stmt = mysqli_prepare($conn, "SELECT id, title, description, gambar, created_at FROM projects ORDER BY id DESC");

mysqli_stmt_execute($stmt);
$result = mysqli_stmt_get_result($stmt);
?>
<section class="hero">
    <div class="hero-inner">
        <h2>hello, i'm eko ngebul</h2>
        <br>
        <p class="lead">futsal - Disiplin dan mental juara akan selalu mengalahkan bakat yang malas</p>
    </div>
</section>
    </div>
</section>

<section class="about">
    <div class="about-left">
        <img src="img/yanto eko.jpeg" alt="foto ngebul" class="profile-pic">
        <div class="socials">
            <span>EMAIL: ekongebul@gmail.com</span>   
            <span>WA: 085702345578</span>
            <span>GitHub: @ekongebul</span>           
        </div>
    </div>

    <div class="about-right">
        <h3>about me</h3>
        <p>saya eko ngebul siswa smk hidayah yang ingin menjadi pemain futsal hebat untuk membanggakan nama smk hidayah agar lebih maju & terkenal dengan prestasi prestasi siswa yang punya potensi tinggi.</p>
    </div>
</section>

<section class="portofolio">
    <h3 class="section-title">portofolio</h3>
    <div class="grid">
        <?php while ($row = mysqli_fetch_assoc($result)): ?>
            <article class="card">
                <?php if (!empty($row['gambar']) && file_exists('assets/images/' . $row['gambar'])): ?>
                    <div class="card-media">
                        <img src="assets/images/<?php echo htmlspecialchars($row['gambar']); ?>" alt="<?php echo htmlspecialchars($row['title']); ?>">
                    </div>
                <?php else: ?>
                    <div class="card-media noimg">
                        <span>no image</span>      
                    </div>
                <?php endif; ?>
                <div class="card-body">
                    <h4><?php echo htmlspecialchars($row['created_at']); ?></h4>
                    <p class="muted"><?php echo nl2br(htmlspecialchars($row['description'])); ?></p>
                    <span class="meta"><?php echo htmlspecialchars($row['created_at']); ?></span>
                </div>
            </article>
        <?php endwhile; ?>
    </div>
</section>

<section class="contact">
    <h3 class="section-title">contact me</h3>
    <p>jika tertarik dan ingin gabung, hubungi via email atau wa yang tercantum di atas.</p>
</section>

<?php
include 'includes/footer.php';
?>
