<?php
$page_title = 'About Us';
include 'includes/header.php';
?>

<div style="max-width: 800px; margin: 0 auto; padding: 40px 0;">
    <h1 style="margin-bottom: 30px; text-align: center;">About Eric E-Shopping</h1>
    
    <div style="background: var(--white); padding: 40px; border-radius: 8px; box-shadow: var(--shadow); margin-bottom: 40px;">
        <p style="font-size: 1.1rem; margin-bottom: 20px;">
            Welcome to <strong>Eric E-Shopping</strong>, a modern e-commerce platform designed to bridge the gap between quality sellers and valued customers. 
        </p>
        <p style="margin-bottom: 20px;">
            Our mission is to provide a seamless, secure, and enjoyable shopping experience for everyone. Whether you are looking for the latest gadgets, fashion trends, or everyday essentials, Eric E-Shopping is your trusted partner.
        </p>
        
        <h2 style="margin: 30px 0 20px; color: var(--secondary-color);">Our Vision</h2>
        <p style="margin-bottom: 20px;">
            We envision a world where every entrepreneur has the tools to reach a global market and every customer has access to the best products at the most competitive prices.
        </p>

        <h2 style="margin: 30px 0 20px; color: var(--secondary-color);">For Sellers</h2>
        <p style="margin-bottom: 20px;">
            We empower local and international sellers by providing a robust platform to showcase their products, manage orders efficiently, and grow their brand.
        </p>

        <h2 style="margin: 30px 0 20px; color: var(--secondary-color);">For Customers</h2>
        <p>
            We prioritize customer satisfaction by ensuring product quality, secure transactions, and a transparent rating system that helps you make informed decisions.
        </p>
    </div>

    <div style="text-align: center;">
        <h2 style="margin-bottom: 20px;">Join Our Community</h2>
        <div style="display: flex; gap: 20px; justify-content: center;">
            <a href="register.php" class="btn btn-primary">Start Shopping</a>
            <a href="register.php" class="btn" style="border: 2px solid var(--secondary-color); color: var(--secondary-color);">Become a Seller</a>
        </div>
    </div>
</div>

<?php include 'includes/footer.php'; ?>
