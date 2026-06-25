<?php require APPROOT . '/views/inc/header.php'; ?>

<div style="background: linear-gradient(135deg, #eff6ff 0%, #dbeafe 100%); padding: 4rem 2rem; border-radius: 12px; text-align: center; margin-bottom: 2.5rem; border: 1px solid var(--border-color);">
    <h1 style="font-size: 2.5rem; font-weight: 800; color: var(--primary-color); margin-bottom: 1rem; letter-spacing: -1px;">
        <?php echo $data['title']; ?>
    </h1>
    <p style="font-size: 1.15rem; color: var(--text-dark); max-width: 600px; margin: 0 auto 2rem; font-weight: 400;">
        <?php echo $data['description']; ?>
    </p>
    <a href="<?php echo URLROOT; ?>/products/index" class="register-btn" style="padding: 0.85rem 2rem; font-size: 1rem; font-weight: 600; text-decoration: none; box-shadow: 0 4px 6px -1px rgba(37, 99, 235, 0.2);">
        Browse Marketplace Catalog
    </a>
</div>

<div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(300px, 1fr)); gap: 1.5rem; margin-top: 2rem;">
    
    <?php if(isset($_SESSION['user_id'])) : ?>
        <div style="background: var(--bg-white); padding: 1.75rem; border-radius: 8px; border: 1px solid var(--border-color);">
            <h3 style="margin-bottom: 0.75rem; font-weight: 600;">Account Status</h3>
            <p style="font-size: 0.95rem; color: var(--text-muted); margin-bottom: 1.25rem;">
                Hello, <strong><?php echo $_SESSION['user_name']; ?></strong>! You are securely signed in as a <strong><?php echo $_SESSION['user_role']; ?></strong>.
            </p>
            <a href="<?php echo URLROOT; ?>/auth/profile" style="color: var(--primary-color); text-decoration: none; font-size: 0.9rem; font-weight: 500;">
                Manage Profile Settings &rarr;
            </a>
        </div>
        
        <div style="background: var(--bg-white); padding: 1.75rem; border-radius: 8px; border: 1px solid var(--border-color);">
            <h3 style="margin-bottom: 0.75rem; font-weight: 600;">Active Shopping Cart</h3>
            <p style="font-size: 0.95rem; color: var(--text-muted); margin-bottom: 1.25rem;">
                You currently have <strong><?php echo isset($_SESSION['cart']) ? count($_SESSION['cart']) : 0; ?></strong> unique items staged in your basket.
            </p>
            <a href="<?php echo URLROOT; ?>/cart/index" style="color: var(--primary-color); text-decoration: none; font-size: 0.9rem; font-weight: 500;">
                Review and Checkout &rarr;
            </a>
        </div>
    <?php else : ?>
        <div style="background: var(--bg-white); padding: 1.75rem; border-radius: 8px; border: 1px solid var(--border-color);">
            <h3 style="margin-bottom: 0.75rem; font-weight: 600;">Personalized Experience</h3>
            <p style="font-size: 0.95rem; color: var(--text-muted); margin-bottom: 1.25rem;">
                Create a secure marketplace profile to safely process orders, track historic invoices, and upload account avatars.
            </p>
            <a href="<?php echo URLROOT; ?>/auth/register" style="color: var(--primary-color); text-decoration: none; font-size: 0.9rem; font-weight: 500;">
                Create an Account Now &rarr;
            </a>
        </div>
    <?php endif; ?>
    
</div>

<?php require APPROOT . '/views/inc/footer.php'; ?>