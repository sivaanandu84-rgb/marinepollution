<?php
require_once 'config.php';
$page_title = 'Ecological & Human Impacts';
include 'header.php';
?>

<section class="page-header">
    <div class="container">
        <h1>Ripple Effects: Wildlife & Humanity</h1>
        <p>From coral bleaching to seafood contamination</p>
    </div>
</section>

<section class="content-section container">
    <div class="impact-grid">
        <div class="impact-item">
            <i class="fas fa-fish"></i>
            <h3>Marine Life</h3>
            <p>Over 1 million seabirds and 100,000 marine mammals die from plastic ingestion or entanglement each year.</p>
            <ul style="margin-top: 1rem; text-align: left;">
                <li>✓ 50% of sea turtles have ingested plastic</li>
                <li>✓ 90% of seabirds have plastic in their stomachs</li>
                <li>✓ Whales starve with stomachs full of plastic</li>
            </ul>
        </div>
        <div class="impact-item">
            <i class="fas fa-lungs"></i>
            <h3>Human Health</h3>
            <p>Toxins from polluted seafood can cause neurological damage, cancer, and reproductive issues.</p>
            <ul style="margin-top: 1rem; text-align: left;">
                <li>✓ Microplastics found in human blood</li>
                <li>✓ Mercury contamination in fish affects brain development</li>
                <li>✓ Coastal communities face higher cancer rates</li>
            </ul>
        </div>
        <div class="impact-item">
            <i class="fas fa-tree"></i>
            <h3>Ecosystem Collapse</h3>
            <p>Coral reefs, mangroves, and seagrass beds are smothered by debris and affected by ocean acidification.</p>
            <ul style="margin-top: 1rem; text-align: left;">
                <li>✓ 50% of coral reefs already lost</li>
                <li>✓ Mangroves disappearing 3-5x faster than forests</li>
                <li>✓ Ocean acidification threatens shell-forming organisms</li>
            </ul>
        </div>
    </div>
    
    <div class="highlight">
        <img src="images/tu.avif" alt="Sea turtle" onerror="this.src='https://placehold.co/800x400/1e2a3a/white?text=Sea+Turtle+Struggles'">
        <p><strong>Sea turtles mistake plastic bags for jellyfish.</strong> Nearly every sea turtle on the planet has ingested plastic. This leads to intestinal blockage, starvation, and death.</p>
    </div>
    
    <div class="two-column" style="margin-top: 3rem;">
        <div>
            <h2>The Food Chain Effect</h2>
            <p>Pollution doesn't stay in one place — it moves up the food chain. Small fish ingest microplastics, larger fish eat those fish, and humans eat the larger fish. This process, called <strong>bioaccumulation</strong>, means toxins become more concentrated at each level.</p>
            <p>Top predators like tuna, sharks, and dolphins have the highest levels of toxins in their bodies.</p>
        </div>
        <div>
            <h2>Economic Impact</h2>
            <p>Marine pollution also has severe economic consequences:</p>
            <ul style="margin-left: 1.5rem;">
                <li>$13 billion annual loss from plastic pollution to marine industries</li>
                <li>Declining fisheries affect 200 million jobs worldwide</li>
                <li>Tourism losses from polluted beaches</li>
                <li>Increased healthcare costs from pollution-related illnesses</li>
            </ul>
        </div>
    </div>
    
    <div class="fact-box">
        <i class="fas fa-chart-line"></i> 
        <strong>The Cost of Inaction:</strong> If we don't act now, the economic damage from marine pollution could reach $100 billion annually by 2030.
    </div>
</section>

<?php include 'footer.php'; ?>