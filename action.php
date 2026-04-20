<?php
require_once 'config.php';
$page_title = 'Take Action - Be the Change';

$recent_pledges = get_recent_pledges($conn, 10);
$pledge_response = $_SESSION['pledge_response'] ?? null;
unset($_SESSION['pledge_response']);

include 'header.php';
?>

<section class="page-header">
    <div class="container">
        <h1>Your Turn: Take Action Now</h1>
        <p>Small steps. Big waves. Join the movement for plastic-free seas.</p>
    </div>
</section>

<?php if($pledge_response): ?>
<div class="container">
    <div class="alert alert-<?php echo $pledge_response['success'] ? 'success' : 'error'; ?>">
        <?php echo htmlspecialchars($pledge_response['message']); ?>
    </div>
</div>
<?php endif; ?>

<section class="container action-steps">
    <div class="step">
        <i class="fas fa-trash-alt"></i>
        <h3>Join a cleanup</h3>
        <p>Participate in local beach or river cleanups. Remove trash before it reaches the ocean.</p>
    </div>
    <div class="step">
        <i class="fas fa-shopping-bag"></i>
        <h3>Reject single-use plastics</h3>
        <p>Bring your own coffee cup, cutlery, and shopping bags. Avoid microplastics in cosmetics.</p>
    </div>
    <div class="step">
        <i class="fas fa-vote-yea"></i>
        <h3>Advocate for policy change</h3>
        <p>Sign petitions, write to local representatives, support plastic bans and circular economy.</p>
    </div>
    <div class="step">
        <i class="fas fa-graduation-cap"></i>
        <h3>Spread awareness</h3>
        <p>Share facts, follow ocean conservation groups, educate friends and family.</p>
    </div>
</section>

<div class="pledge-box">
    <h3>Take the Ocean Guardian Pledge</h3>
    <p>I commit to reducing my plastic footprint and protecting marine life.</p>
    
    <form action="process_pledge.php" method="POST" class="pledge-form">
        <input type="text" name="name" placeholder="Your Name" required>
        <input type="email" name="email" placeholder="Your Email" required>
        <textarea name="pledge_text" placeholder="Write your personal pledge..." rows="3" required></textarea>
        <input type="hidden" name="csrf_token" value="<?php echo generate_csrf_token(); ?>">
        <button type="submit" name="submit_pledge" class="btn btn-primary">
            <i class="fas fa-hand-peace"></i> Take pledge now
        </button>
    </form>
</div>

<?php if(!empty($recent_pledges)): ?>
<section class="recent-pledges container">
    <h3>Recent Ocean Guardians</h3>
    <div class="pledges-list">
        <?php foreach($recent_pledges as $pledge): ?>
        <div class="pledge-item">
            <strong><?php echo htmlspecialchars($pledge['name']); ?></strong>
            <p>"<?php echo htmlspecialchars($pledge['pledge_text']); ?>"</p>
            <small><?php echo date('F j, Y', strtotime($pledge['created_at'])); ?></small>
        </div>
        <?php endforeach; ?>
    </div>
</section>
<?php endif; ?>

<?php include 'footer.php'; ?>