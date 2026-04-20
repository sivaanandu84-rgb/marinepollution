<?php
require_once 'config.php';
$page_title = 'Industrial & Agricultural Runoff';
include 'header.php';
?>

<section class="page-header">
    <div class="container">
        <h1>Industrial & Agricultural Runoff</h1>
        <p>Chemicals, heavy metals, and nutrient overloads</p>
    </div>
</section>

<section class="content-section container">
    <div class="two-column reverse">
        <div>
            <h2>Dead Zones & Toxic Tides</h2>
            <p>Fertilizers, sewage, and industrial waste cause harmful algal blooms that deplete oxygen, creating "dead zones" where nothing can survive. The Gulf of Mexico dead zone spans over 6,000 square miles. Heavy metals like mercury accumulate in fish — posing severe health risks to humans and predators.</p>
            <p>Industrial accidents like oil spills cause immediate destruction, but chronic pollution is equally devastating.</p>
            
            <h3>Common Industrial Pollutants:</h3>
            <ul style="margin-left: 1.5rem; margin-top: 1rem;">
                <li><strong>Heavy Metals:</strong> Mercury, Lead, Cadmium</li>
                <li><strong>Chemicals:</strong> PCBs, Dioxins, Pesticides</li>
                <li><strong>Nutrients:</strong> Nitrogen, Phosphorus (causing algal blooms)</li>
                <li><strong>Oil & Petroleum:</strong> From spills and runoff</li>
            </ul>
        </div>
        <div>
            <img src="images/marine.webp" alt="Factory discharging waste" onerror="this.src='https://placehold.co/600x400/1e2a3a/white?text=Industrial+Runoff'">
        </div>
    </div>
    
    <div class="stats-mini">
        <span><i class="fas fa-skull-crossbones"></i> 500+ coastal dead zones worldwide</span>
        <span><i class="fas fa-oil-can"></i> Thousands of oil spills yearly</span>
        <span><i class="fas fa-fish"></i> 400+ fish species affected by mercury</span>
    </div>
    
    <div class="fact-box" style="background: #ffebee; border-left: 4px solid #c62828;">
        <i class="fas fa-exclamation-triangle" style="color: #c62828;"></i> 
        <strong>Case Study: Gulf of Mexico Dead Zone</strong><br>
        Each summer, a dead zone the size of New Jersey appears in the Gulf of Mexico due to nutrient runoff from farms along the Mississippi River.
    </div>
    
    <div class="two-column">
        <div>
            <h2>Solutions to Industrial Pollution</h2>
            <p>While industrial pollution is a massive challenge, solutions exist:</p>
            <ul style="margin-left: 1.5rem; margin-top: 0.5rem;">
                <li>Stricter regulations on industrial discharge</li>
                <li>Improved wastewater treatment facilities</li>
                <li>Sustainable farming practices (buffer zones, precision agriculture)</li>
                <li>Green chemistry and cleaner production methods</li>
                <li>Regular monitoring and enforcement</li>
            </ul>
            <a href="solutions.php" class="read-more" style="margin-top: 1rem; display: inline-block;">Explore more solutions →</a>
        </div>
        <div>
            <img src="images/tu.avif" alt="Clean water" onerror="this.src='https://placehold.co/600x400/1e2a3a/white?text=Clean+Water'">
        </div>
    </div>
</section>

<?php include 'footer.php'; ?>