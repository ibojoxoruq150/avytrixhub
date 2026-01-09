<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>AvyTrix Fresh Market - Local Farm Products & Organic Vegetables</title>
    <meta name="description" content="AvyTrix Fresh Market offers the finest locally grown produce, organic vegetables, and farm-fresh goods. Click here to continue exploring our seasonal selections and community-focused agricultural marketplace serving fresh harvests daily.">
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        .main-container-xyz789 {
            font-family: 'Georgia', serif;
            line-height: 1.6;
            color: #2c3e50;
            background: linear-gradient(135deg, #f5f7fa 0%, #c3cfe2 100%);
        }

        .header-section-abc123 {
            background: linear-gradient(45deg, #27ae60, #2ecc71);
            color: white;
            padding: 1rem 0;
            box-shadow: 0 4px 6px rgba(0,0,0,0.1);
            position: sticky;
            top: 0;
            z-index: 1000;
        }

        .nav-wrapper-def456 {
            max-width: 1200px;
            margin: 0 auto;
            display: flex;
            justify-content: space-between;
            align-items: center;
            padding: 0 2rem;
        }

        .logo-text-ghi789 {
            font-size: 2.5rem;
            font-weight: bold;
            text-shadow: 2px 2px 4px rgba(0,0,0,0.3);
        }

        .navigation-menu-jkl012 {
            display: flex;
            list-style: none;
            gap: 2rem;
        }

        .nav-link-mno345 {
            color: white;
            text-decoration: none;
            font-weight: 500;
            transition: all 0.3s ease;
            padding: 0.5rem 1rem;
            border-radius: 25px;
        }

        .nav-link-mno345:hover {
            background: rgba(255,255,255,0.2);
            transform: translateY(-2px);
        }

        .hero-banner-pqr678 {
            background: linear-gradient(rgba(0,0,0,0.4), rgba(0,0,0,0.4)), url('https://images.pexels.com/photos/1300972/pexels-photo-1300972.jpeg');
            background-size: cover;
            background-position: center;
            height: 70vh;
            display: flex;
            align-items: center;
            justify-content: center;
            text-align: center;
            color: white;
        }

        .hero-content-stu901 {
            max-width: 800px;
            padding: 2rem;
        }

        .hero-title-vwx234 {
            font-size: 3.5rem;
            margin-bottom: 1rem;
            text-shadow: 3px 3px 6px rgba(0,0,0,0.5);
        }

        .hero-subtitle-yza567 {
            font-size: 1.3rem;
            margin-bottom: 2rem;
            opacity: 0.9;
        }

        .cta-button-bcd890 {
            background: #e74c3c;
            color: white;
            padding: 1rem 2rem;
            border: none;
            border-radius: 50px;
            font-size: 1.1rem;
            cursor: pointer;
            transition: all 0.3s ease;
            text-decoration: none;
            display: inline-block;
            box-shadow: 0 4px 15px rgba(231, 76, 60, 0.4);
        }

        .cta-button-bcd890:hover {
            background: #c0392b;
            transform: translateY(-3px);
            box-shadow: 0 6px 20px rgba(231, 76, 60, 0.6);
        }

        .content-section-efg123 {
            max-width: 1200px;
            margin: 0 auto;
            padding: 4rem 2rem;
        }

        .section-block-hij456 {
            background: white;
            margin: 3rem 0;
            padding: 3rem;
            border-radius: 15px;
            box-shadow: 0 10px 30px rgba(0,0,0,0.1);
            transition: transform 0.3s ease;
        }

        .section-block-hij456:hover {
            transform: translateY(-5px);
        }

        .block-title-klm789 {
            font-size: 2.2rem;
            color: #27ae60;
            margin-bottom: 1.5rem;
            border-bottom: 3px solid #2ecc71;
            padding-bottom: 0.5rem;
        }

        .block-content-nop012 {
            font-size: 1.1rem;
            line-height: 1.8;
            color: #34495e;
        }

        .image-wrapper-qrs345 {
            text-align: center;
            margin: 2rem 0;
        }

        .content-image-tuv678 {
            max-width: 100%;
            height: 300px;
            object-fit: cover;
            border-radius: 10px;
            box-shadow: 0 5px 15px rgba(0,0,0,0.2);
        }

        .grid-container-wxy901 {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(300px, 1fr));
            gap: 2rem;
            margin: 3rem 0;
        }

        .grid-item-zab234 {
            background: #ecf0f1;
            padding: 2rem;
            border-radius: 10px;
            border-left: 5px solid #3498db;
        }

        .review-section-cde567 {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white;
            padding: 4rem 2rem;
            margin: 3rem 0;
            border-radius: 15px;
        }

        .review-item-fgh890 {
            background: rgba(255,255,255,0.1);
            padding: 2rem;
            margin: 1rem 0;
            border-radius: 10px;
            backdrop-filter: blur(10px);
        }

        .reviewer-name-ijk123 {
            font-weight: bold;
            color: #f1c40f;
            margin-top: 1rem;
        }

        .footer-section-lmn456 {
            background: #2c3e50;
            color: white;
            padding: 3rem 2rem 1rem;
            text-align: center;
        }

        .footer-content-opq789 {
            max-width: 1200px;
            margin: 0 auto;
        }

        .contact-info-rst012 {
            margin: 2rem 0;
            font-size: 1.1rem;
        }

        .phone-link-uvw345 {
            color: #3498db;
            text-decoration: none;
            font-weight: bold;
        }

        .phone-link-uvw345:hover {
            color: #2980b9;
        }

        .modal-overlay-xyz678 {
            display: none;
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background: rgba(0,0,0,0.8);
            z-index: 2000;
        }

        .modal-content-abc901 {
            position: absolute;
            top: 50%;
            left: 50%;
            transform: translate(-50%, -50%);
            background: white;
            padding: 2rem;
            border-radius: 10px;
            max-width: 80%;
            max-height: 80%;
            overflow-y: auto;
        }

        .close-button-def234 {
            float: right;
            font-size: 2rem;
            cursor: pointer;
            color: #e74c3c;
        }

        .continue-link-ghi567 {
            background: #f39c12;
            color: white;
            padding: 0.8rem 1.5rem;
            text-decoration: none;
            border-radius: 25px;
            display: inline-block;
            margin: 1rem 0;
            transition: all 0.3s ease;
        }

        .continue-link-ghi567:hover {
            background: #e67e22;
            transform: scale(1.05);
        }

        .highlight-box-jkl890 {
            background: linear-gradient(45deg, #ff6b6b, #ee5a24);
            color: white;
            padding: 2rem;
            border-radius: 15px;
            margin: 2rem 0;
            text-align: center;
        }

        @media (max-width: 768px) {
            .navigation-menu-jkl012 {
                flex-direction: column;
                gap: 1rem;
            }
            
            .hero-title-vwx234 {
                font-size: 2.5rem;
            }
            
            .nav-wrapper-def456 {
                flex-direction: column;
                gap: 1rem;
            }
        }
    </style>
</head>
<body class="main-container-xyz789">
    <header class="header-section-abc123">
        <nav class="nav-wrapper-def456">
            <div class="logo-text-ghi789">AvyTrix Market</div>
            <ul class="navigation-menu-jkl012">
                <li><a href="#seasonal-produce-mno345" class="nav-link-mno345">Seasonal Produce</a></li>
                <li><a href="#farm-history-pqr678" class="nav-link-mno345">Our Story</a></li>
                <li><a href="#community-garden-stu901" class="nav-link-mno345">Community Garden</a></li>
                <li><a href="#harvest-methods-vwx234" class="nav-link-mno345">Growing Methods</a></li>
                <li><a href="#vendor-spotlight-yza567" class="nav-link-mno345">Local Vendors</a></li>
                <li><a href="#sustainability-bcd890" class="nav-link-mno345">Sustainability</a></li>
                <li><a href="#reviews-efg123" class="nav-link-mno345">Reviews</a></li>
            </ul>
        </nav>
    </header>

    <section class="hero-banner-pqr678">
        <div class="hero-content-stu901">
            <h1 class="hero-title-vwx234">Fresh From Farm to Table</h1>
            <p class="hero-subtitle-yza567">Discover the authentic taste of locally grown vegetables, fruits, and artisanal goods at AvyTrix Fresh Market</p>
            <a href="#seasonal-produce-mno345" class="cta-button-bcd890">Explore Our Harvest</a>
        </div>
    </section>

    <main class="content-section-efg123">
        <section id="seasonal-produce-mno345" class="section-block-hij456">
            <h2 class="block-title-klm789">Seasonal Produce Collection</h2>
            <div class="image-wrapper-qrs345">
                <img src="https://images.pexels.com/photos/1435904/pexels-photo-1435904.jpeg" alt="Fresh seasonal vegetables" class="content-image-tuv678">
            </div>
            <div class="block-content-nop012">
                <p>Our seasonal produce represents the pinnacle of agricultural excellence, harvested at peak ripeness to ensure maximum nutritional value and flavor intensity. Each morning, our dedicated team carefully selects the finest specimens from our network of certified organic farms located within a 50-mile radius of our market location.</p>
                
                <div class="highlight-box-jkl890">
                    <h3>Spring Harvest Highlights</h3>
                    <p>Tender asparagus spears, crisp lettuce varieties, vibrant radishes, and sweet peas dominate our spring selection. <a href="#community-garden-stu901" class="continue-link-ghi567">Click here to continue</a> exploring our seasonal rotation program.</p>
                </div>
                
                <p>The summer months bring an abundance of tomatoes in seventeen different heirloom varieties, each with distinct flavor profiles ranging from sweet cherry types to robust beefsteak cultivars. Our cucumber selection includes traditional slicing varieties alongside specialty pickling types, while our pepper collection spans from mild bell peppers to moderately spiced jalapeños.</p>
                
                <div class="grid-container-wxy901">
                    <div class="grid-item-zab234">
                        <h4>Root Vegetables</h4>
                        <p>Carrots, beets, turnips, and parsnips grown in mineral-rich soil conditions that enhance their natural sweetness and nutritional density.</p>
                    </div>
                    <div class="grid-item-zab234">
                        <h4>Leafy Greens</h4>
                        <p>Spinach, kale, arugula, and mixed salad greens harvested daily to maintain optimal freshness and vitamin content.</p>
                    </div>
                    <div class="grid-item-zab234">
                        <h4>Seasonal Fruits</h4>
                        <p>Strawberries, blueberries, raspberries, and blackberries picked at perfect ripeness for maximum flavor concentration.</p>
                    </div>
                </div>
            </div>
        </section>

        <section id="farm-history-pqr678" class="section-block-hij456">
            <h2 class="block-title-klm789">Our Agricultural Heritage</h2>
            <div class="image-wrapper-qrs345">
                <img src="https://images.pexels.com/photos/2132250/pexels-photo-2132250.jpeg" alt="Historic farm buildings" class="content-image-tuv678">
            </div>
            <div class="block-content-nop012">
                <p>The AvyTrix Fresh Market story began in 1987 when Margaret Thornfield inherited a modest 15-acre plot from her grandmother's estate. What started as a small family garden gradually evolved into a comprehensive agricultural operation spanning multiple farms across three counties.</p>
                
                <p>During the early 1990s, Margaret partnered with local agricultural extension services to implement sustainable farming practices that would become the foundation of our current operations. The introduction of companion planting techniques in 1994 increased crop yields by 40% while simultaneously reducing the need for external pest control measures.</p>
                
                <p>By 1998, the operation had expanded to include twelve partner farms, each specializing in specific crop categories based on their unique soil compositions and microclimates. The establishment of our central distribution facility in 2003 enabled us to coordinate harvesting schedules and maintain consistent quality standards across all participating farms.</p>
                
                <div class="highlight-box-jkl890">
                    <h3>Milestone Achievements</h3>
                    <p>2005: Received state certification for organic farming practices<br>
                    2008: Launched community-supported agriculture program<br>
                    2012: Implemented renewable energy systems across all facilities<br>
                    2016: Established seed preservation program for heirloom varieties</p>
                </div>
                
                <p>The devastating drought of 2007 tested our resilience and led to the development of innovative water conservation systems that now serve as models for other agricultural operations throughout the region. Our investment in drip irrigation technology and rainwater harvesting infrastructure reduced water consumption by 35% while maintaining crop productivity levels.</p>
            </div>
        </section>

        <section id="community-garden-stu901" class="section-block-hij456">
            <h2 class="block-title-klm789">Community Garden Initiative</h2>
            <div class="image-wrapper-qrs345">
                <img src="https://images.pexels.com/photos/1301856/pexels-photo-1301856.jpeg" alt="Community garden plots" class="content-image-tuv678">
            </div>
            <div class="block-content-nop012">
                <p>Our community garden program encompasses 200 individual plots distributed across four locations, providing residents with opportunities to cultivate their own fresh produce while learning sustainable gardening techniques. Each plot measures 10x12 feet and includes access to shared tool storage, composting facilities, and irrigation systems.</p>
                
                <p>Weekly educational workshops cover topics ranging from soil preparation and seed starting to pest management and harvest timing. Experienced master gardeners volunteer their time to provide personalized guidance to newcomers, ensuring successful growing experiences regardless of previous gardening knowledge.</p>
                
                <a href="#harvest-methods-vwx234" class="continue-link-ghi567">Click here to continue</a>
                
                <p>The children's education program introduces young participants to agricultural concepts through hands-on activities including seed planting, plant observation journals, and harvest celebrations. Students from local elementary schools visit monthly to observe plant growth cycles and participate in seasonal maintenance activities.</p>
                
                <div class="grid-container-wxy901">
                    <div class="grid-item-zab234">
                        <h4>Plot Rental Program</h4>
                        <p>Annual memberships include plot access, basic tools, seeds, and educational resources for successful vegetable gardening.</p>
                    </div>
                    <div class="grid-item-zab234">
                        <h4>Volunteer Opportunities</h4>
                        <p>Community members contribute through maintenance activities, educational program assistance, and special event coordination.</p>
                    </div>
                    <div class="grid-item-zab234">
                        <h4>Harvest Sharing</h4>
                        <p>Surplus produce from community plots supports local food assistance programs and senior nutrition initiatives.</p>
                    </div>
                </div>
            </div>
        </section>

        <section id="harvest-methods-vwx234" class="section-block-hij456">
            <h2 class="block-title-klm789">Sustainable Growing Methods</h2>
            <div class="image-wrapper-qrs345">
                <img src="https://images.pexels.com/photos/1459339/pexels-photo-1459339.jpeg" alt="Sustainable farming techniques" class="content-image-tuv678">
            </div>
            <div class="block-content-nop012">
                <p>Our comprehensive approach to sustainable agriculture integrates traditional farming wisdom with modern scientific understanding to create growing systems that enhance soil health while producing nutritious, flavorful crops. Crop rotation schedules follow a seven-year cycle that maximizes soil nutrient availability and minimizes pest pressure.</p>
                
                <p>Beneficial insect habitats strategically placed throughout growing areas provide natural pest control services while supporting local pollinator populations. Native wildflower strips border each field section, creating corridors that encourage biodiversity and provide nectar sources for bees, butterflies, and other beneficial insects.</p>
                
                <p>Composting operations process organic waste materials from market activities, restaurant partnerships, and yard waste collection programs to create nutrient-rich soil amendments. The three-stage composting system produces finished compost in 90-day cycles, generating approximately 500 cubic yards of high-quality organic matter annually.</p>
                
                <div class="highlight-box-jkl890">
                    <h3>Soil Health Indicators</h3>
                    <p>Regular soil testing monitors pH levels, nutrient content, organic matter percentage, and beneficial microorganism populations to ensure optimal growing conditions.</p>
                </div>
                
                <p>Cover crop plantings during off-seasons prevent soil erosion while adding nitrogen and organic matter to growing areas. Winter rye, crimson clover, and Austrian peas serve as primary cover crop species, each selected for specific soil improvement characteristics and climate adaptability.</p>
            </div>
        </section>

        <section id="vendor-spotlight-yza567" class="section-block-hij456">
            <h2 class="block-title-klm789">Local Vendor Partnerships</h2>
            <div class="image-wrapper-qrs345">
                <img src="https://images.pexels.com/photos/1656663/pexels-photo-1656663.jpeg" alt="Local farmers and vendors" class="content-image-tuv678">
            </div>
            <div class="block-content-nop012">
                <p>Our vendor network includes 47 local producers specializing in diverse agricultural products ranging from traditional vegetables and fruits to specialty herbs, edible flowers, and artisanal food products. Each vendor undergoes a comprehensive evaluation process that examines growing practices, product quality, and commitment to sustainable agriculture principles.</p>
                
                <p>The Riverside Herb Farm contributes over 30 varieties of culinary and medicinal herbs, including rare species like lemon verbena, chocolate mint, and purple basil. Their greenhouse operations enable year-round production of tender herbs that would otherwise be unavailable during winter months.</p>
                
                <a href="#sustainability-bcd890" class="continue-link-ghi567">Click here to continue</a>
                
                <p>Sunset Valley Orchards provides seasonal fruit selections including heirloom apple varieties, European plums, and cold-hardy peaches. Their integrated pest management approach combines beneficial insect releases with targeted organic treatments to maintain fruit quality without synthetic pesticide applications.</p>
                
                <div class="grid-container-wxy901">
                    <div class="grid-item-zab234">
                        <h4>Mountain View Mushrooms</h4>
                        <p>Specializes in gourmet mushroom cultivation including shiitake, oyster, and lion's mane varieties grown on locally sourced hardwood substrates.</p>
                    </div>
                    <div class="grid-item-zab234">
                        <h4>Prairie Wind Grains</h4>
                        <p>Heritage grain varieties including emmer wheat, spelt, and ancient corn cultivars processed using traditional stone-grinding methods.</p>
                    </div>
                    <div class="grid-item-zab234">
                        <h4>Wildflower Honey Collective</h4>
                        <p>Raw honey products from apiaries located throughout the region, each reflecting unique floral sources and seasonal variations.</p>
                    </div>
                </div>
                
                <p>Quality assurance protocols require regular product inspections, documentation of growing practices, and adherence to food safety standards that exceed minimum regulatory requirements. Vendor education programs provide ongoing training in post-harvest handling, storage techniques, and customer service excellence.</p>
            </div>
        </section>

        <section id="sustainability-bcd890" class="section-block-hij456">
            <h2 class="block-title-klm789">Environmental Stewardship</h2>
            <div class="image-wrapper-qrs345">
                <img src="https://images.pexels.com/photos/1595104/pexels-photo-1595104.jpeg" alt="Sustainable farming practices" class="content-image-tuv678">
            </div>
            <div class="block-content-nop012">
                <p>Environmental responsibility guides every aspect of our operations, from energy-efficient refrigeration systems to biodegradable packaging materials. Solar panel installations across market facilities generate 75% of our electrical needs, while geothermal systems provide climate control for storage areas.</p>
                
                <p>Water conservation measures include rainwater collection systems with 15,000-gallon storage capacity, greywater recycling for irrigation purposes, and drought-resistant landscaping around market buildings. Smart irrigation controllers adjust watering schedules based on weather conditions and soil moisture levels.</p>
                
                <p>Waste reduction initiatives have eliminated single-use plastic bags in favor of compostable alternatives made from plant-based materials. Customer education programs promote reusable shopping bags and containers while providing information about proper composting techniques for organic waste.</p>
                
                <div class="highlight-box-jkl890">
                    <h3>Carbon Footprint Reduction</h3>
                    <p>Transportation efficiency improvements include route optimization for delivery vehicles and partnerships with local distribution networks to minimize fuel consumption.</p>
                    <a href="#reviews-efg123" class="continue-link-ghi567">Click here to continue</a>
                </div>
                
                <p>Habitat restoration projects on unused portions of farm properties create wildlife corridors and support native plant communities. Pollinator gardens featuring native flowering plants provide essential resources for bees, butterflies, and other beneficial insects throughout the growing season.</p>
            </div>
        </section>

        <section id="reviews-efg123" class="review-section-cde567">
            <h2 class="block-title-klm789" style="color: white; border-bottom-color: #f1c40f;">Customer Experiences</h2>
            
            <div class="review-item-fgh890">
                <p>"The tomatoes from AvyTrix Market have completely changed my perspective on what fresh produce should taste like. Every variety offers distinct flavors that remind me of my grandmother's garden from decades ago. The staff knowledge about growing methods and seasonal availability helps me plan meals around peak freshness periods."</p>
                <div class="reviewer-name-ijk123">- Rebecca Martinez, Local Chef</div>
            </div>
            
            <div class="review-item-fgh890">
                <p>"Participating in the community garden program has been transformative for our family. My children now understand where food comes from and actively request vegetables they've helped grow. The educational workshops provided practical skills that improved our home gardening success dramatically."</p>
                <div class="reviewer-name-ijk123">- David Thompson, Parent & Gardener</div>
            </div>
            
            <div class="review-item-fgh890">
                <p>"As someone managing dietary restrictions, I appreciate the detailed information available about growing practices and harvest dates. The vendor diversity ensures consistent availability of specialty items that support my nutritional needs throughout the year."</p>
                <div class="reviewer-name-ijk123">- Sarah Chen, Nutrition Consultant</div>
            </div>
            
            <div class="review-item-fgh890">
                <p>"The sustainability practices implemented at AvyTrix Market align perfectly with my environmental values. Knowing that my food purchases support regenerative agriculture and local ecosystem health makes every shopping trip feel meaningful and purposeful."</p>
                <div class="reviewer-name-ijk123">- Michael Rodriguez, Environmental Educator</div>
            </div>
            
            <div class="review-item-fgh890">
                <p>"The seasonal variety keeps our meal planning exciting and adventurous. Discovering new vegetables and learning preparation techniques from knowledgeable vendors has expanded our culinary horizons significantly. The quality consistency across all products builds confidence in every purchase decision."</p>
                <div class="reviewer-name-ijk123">- Jennifer Walsh, Home Cook</div>
            </div>
        </section>
    </main>

    <footer class="footer-section-lmn456">
        <div class="footer-content-opq789">
            <h3>AvyTrix Fresh Market</h3>
            <div class="contact-info-rst012">
                <p>📍 2847 Harvest Lane, Greenfield Valley, State 45789</p>
                <p>📞 <a href="tel:+15559847362" class="phone-link-uvw345">Call Now: (555) 984-7362</a></p>
                <p>✉️ info@avytrixmarket.com</p>
                <p>🕒 Open Daily: 7:00 AM - 6:00 PM</p>
            </div>
            
            <div style="margin: 2rem 0;">
                <a href="#" onclick="showModal('privacy')" style="color: #3498db; margin: 0 1rem;">Privacy Policy</a>
                <a href="#" onclick="showModal('terms')" style="color: #3498db; margin: 0 1rem;">Terms of Service</a>
            </div>
            
            <p>&copy; 2024 AvyTrix Fresh Market. All rights reserved. Committed to sustainable agriculture and community wellness.</p>
        </div>
    </footer>

    <!-- Privacy Policy Modal -->
    <div id="privacy-modal" class="modal-overlay-xyz678">
        <div class="modal-content-abc901">
            <span class="close-button-def234" onclick="closeModal('privacy')">&times;</span>
            <h2>Privacy Policy</h2>
            <p><strong>Effective Date:</strong> January 1, 2024</p>
            
            <h3>Information Collection</h3>
            <p>AvyTrix Fresh Market collects information you provide directly, such as when you create an account, make purchases, or contact us. This includes name, email address, phone number, and payment information.</p>
            
            <h3>Information Usage</h3>
            <p>We use collected information to process transactions, communicate about products and services, improve our offerings, and comply with legal obligations.</p>
            
            <h3>Information Sharing</h3>
            <p>We do not sell, trade, or rent personal information to third parties. Information may be shared with service providers who assist in business operations under strict confidentiality agreements.</p>
            
            <h3>Data Security</h3>
            <p>We implement appropriate security measures to protect personal information against unauthorized access, alteration, disclosure, or destruction.</p>
            
            <h3>Contact Information</h3>
            <p>Questions about this privacy policy can be directed to info@avytrixmarket.com or (555) 984-7362.</p>
        </div>
    </div>

    <!-- Terms of Service Modal -->
    <div id="terms-modal" class="modal-overlay-xyz678">
        <div class="modal-content-abc901">
            <span class="close-button-def234" onclick="closeModal('terms')">&times;</span>
            <h2>Terms of Service</h2>
            <p><strong>Effective Date:</strong> January 1, 2024</p>
            
            <h3>Acceptance of Terms</h3>
            <p>By accessing and using AvyTrix Fresh Market services, you accept and agree to be bound by these terms and conditions.</p>
            
            <h3>Product Availability</h3>
            <p>Product availability varies based on seasonal conditions and harvest schedules. We reserve the right to limit quantities and discontinue products without notice.</p>
            
            <h3>Payment Terms</h3>
            <p>Payment is due at time of purchase. We accept cash, credit cards, and electronic payments. Returned checks incur a processing fee.</p>
            
            <h3>Liability Limitations</h3>
            <p>AvyTrix Fresh Market liability is limited to the purchase amount of products involved in any claim or dispute.</p>
            
            <h3>Modifications</h3>
            <p>These terms may be updated periodically. Continued use of services constitutes acceptance of modified terms.</p>
            
            <h3>Contact Information</h3>
            <p>Questions regarding these terms should be directed to info@avytrixmarket.com or (555) 984-7362.</p>
        </div>
    </div>

    <script>
        function showModal(type) {
            document.getElementById(type + '-modal').style.display = 'block';
        }

        function closeModal(type) {
            document.getElementById(type + '-modal').style.display = 'none';
        }

        window.onclick = function(event) {
            if (event.target.classList.contains('modal-overlay-xyz678')) {
                event.target.style.display = 'none';
            }
        }

        // Smooth scrolling for navigation links
        document.querySelectorAll('a[href^="#"]').forEach(anchor => {
            anchor.addEventListener('click', function (e) {
                e.preventDefault();
                const target = document.querySelector(this.getAttribute('href'));
                if (target) {
                    target.scrollIntoView({
                        behavior: 'smooth',
                        block: 'start'
                    });
                }
            });
        });
    </script>
</body>
</html>
