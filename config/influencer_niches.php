<?php

declare(strict_types=1);

/**
 * Creator niche “types” for influencers — multi-select in onboarding.
 * Keys are stable slugs stored in users.influencer_niche_types (JSON array).
 * Optional per-item `image` path (under public/) overrides the group image.
 * Optional per-group `image` overrides the default path for all items in that group.
 * Default group image: images/influencer-niches/groups/{groupKey}.svg
 */
return [
    'lifestyle_everyday' => [
        'label' => 'Lifestyle & Everyday',
        'items' => [
            ['slug' => 'lifestyle', 'label' => 'Lifestyle'],
            ['slug' => 'family_parenting', 'label' => 'Family & Parenting'],
            ['slug' => 'mom_influencers', 'label' => 'Mom Influencers'],
            ['slug' => 'dad_influencers', 'label' => 'Dad Influencers'],
            ['slug' => 'couples', 'label' => 'Couples'],
            ['slug' => 'home_living', 'label' => 'Home & Living'],
            ['slug' => 'minimalist_lifestyle', 'label' => 'Minimalist Lifestyle'],
            ['slug' => 'luxury_lifestyle', 'label' => 'Luxury Lifestyle'],
        ],
    ],
    'food_beverage' => [
        'label' => 'Food & Beverage',
        'items' => [
            ['slug' => 'chefs', 'label' => 'Chefs'],
            ['slug' => 'home_cooks', 'label' => 'Home Cooks'],
            ['slug' => 'food_reviewers', 'label' => 'Food Reviewers'],
            ['slug' => 'bakers_dessert', 'label' => 'Bakers & Dessert Creators'],
            ['slug' => 'healthy_eating', 'label' => 'Healthy Eating'],
            ['slug' => 'nutrition_creators', 'label' => 'Nutrition Creators'],
            ['slug' => 'beverage_coffee_tea', 'label' => 'Beverage / Coffee / Tea Influencers'],
            ['slug' => 'restaurant_reviewers', 'label' => 'Restaurant Reviewers'],
        ],
    ],
    'fashion_beauty' => [
        'label' => 'Fashion & Beauty',
        'items' => [
            ['slug' => 'fashion_influencers', 'label' => 'Fashion Influencers'],
            ['slug' => 'streetwear_creators', 'label' => 'Streetwear Creators'],
            ['slug' => 'luxury_fashion', 'label' => 'Luxury Fashion'],
            ['slug' => 'modest_fashion', 'label' => 'Modest Fashion'],
            ['slug' => 'beauty_influencers', 'label' => 'Beauty Influencers'],
            ['slug' => 'makeup_artists', 'label' => 'Makeup Artists'],
            ['slug' => 'skincare_experts', 'label' => 'Skincare Experts'],
            ['slug' => 'haircare_creators', 'label' => 'Haircare Creators'],
            ['slug' => 'nail_artists', 'label' => 'Nail Artists'],
        ],
    ],
    'travel_hospitality' => [
        'label' => 'Travel & Hospitality',
        'items' => [
            ['slug' => 'travel_influencers', 'label' => 'Travel Influencers'],
            ['slug' => 'hotel_resort_reviewers', 'label' => 'Hotel & Resort Reviewers'],
            ['slug' => 'adventure_travelers', 'label' => 'Adventure Travelers'],
            ['slug' => 'luxury_travel', 'label' => 'Luxury Travel'],
            ['slug' => 'budget_travel', 'label' => 'Budget Travel'],
            ['slug' => 'airline_aviation', 'label' => 'Airline & Aviation Creators'],
            ['slug' => 'digital_nomads', 'label' => 'Digital Nomads'],
        ],
    ],
    'fitness_wellness' => [
        'label' => 'Fitness & Wellness',
        'items' => [
            ['slug' => 'fitness_trainers', 'label' => 'Fitness Trainers'],
            ['slug' => 'gym_creators', 'label' => 'Gym Creators'],
            ['slug' => 'yoga_instructors', 'label' => 'Yoga Instructors'],
            ['slug' => 'mental_wellness', 'label' => 'Mental Wellness Creators'],
            ['slug' => 'meditation_coaches', 'label' => 'Meditation Coaches'],
            ['slug' => 'sports_nutrition', 'label' => 'Sports Nutrition'],
            ['slug' => 'weight_loss_journey', 'label' => 'Weight Loss Journey Creators'],
        ],
    ],
    'entertainment_personality' => [
        'label' => 'Entertainment & Personality',
        'items' => [
            ['slug' => 'comedians', 'label' => 'Comedians'],
            ['slug' => 'actors', 'label' => 'Actors'],
            ['slug' => 'tv_personalities', 'label' => 'TV Personalities'],
            ['slug' => 'presenters_hosts', 'label' => 'Presenters & Hosts'],
            ['slug' => 'meme_creators', 'label' => 'Meme Creators'],
            ['slug' => 'prank_creators', 'label' => 'Prank Creators'],
            ['slug' => 'storytime_creators', 'label' => 'Storytime Creators'],
        ],
    ],
    'tech_gaming' => [
        'label' => 'Tech & Gaming',
        'items' => [
            ['slug' => 'tech_reviewers', 'label' => 'Tech Reviewers'],
            ['slug' => 'gadget_creators', 'label' => 'Gadget Creators'],
            ['slug' => 'mobile_tech', 'label' => 'Mobile Tech'],
            ['slug' => 'pc_setup_creators', 'label' => 'PC Setup Creators'],
            ['slug' => 'gaming_streamers', 'label' => 'Gaming Streamers'],
            ['slug' => 'esports_players', 'label' => 'Esports Players'],
            ['slug' => 'ai_tech_educators', 'label' => 'AI & Tech Educators'],
        ],
    ],
    'automotive' => [
        'label' => 'Automotive',
        'image' => 'images/influencer-niches/groups/default.svg',
        'items' => [
            ['slug' => 'car_reviewers', 'label' => 'Car Reviewers'],
            ['slug' => 'motorsport_creators', 'label' => 'Motorsport Creators'],
            ['slug' => 'bike_influencers', 'label' => 'Bike Influencers'],
            ['slug' => 'offroad_adventure_vehicle_creators', 'label' => 'Off-road & Adventure Vehicle Creators'],
            ['slug' => 'car_modification_creators', 'label' => 'Car Modification Creators'],
        ],
    ],
    'business_education' => [
        'label' => 'Business & Education',
        'image' => 'images/influencer-niches/groups/default.svg',
        'items' => [
            ['slug' => 'entrepreneurs', 'label' => 'Entrepreneurs'],
            ['slug' => 'business_coaches', 'label' => 'Business Coaches'],
            ['slug' => 'finance_influencers', 'label' => 'Finance Influencers'],
            ['slug' => 'investment_creators', 'label' => 'Investment Creators'],
            ['slug' => 'marketing_experts', 'label' => 'Marketing Experts'],
            ['slug' => 'career_coaches', 'label' => 'Career Coaches'],
            ['slug' => 'productivity_creators', 'label' => 'Productivity Creators'],
            ['slug' => 'motivational_speakers', 'label' => 'Motivational Speakers'],
        ],
    ],
    'entertainment_music' => [
        'label' => 'Entertainment & Music',
        'image' => 'images/influencer-niches/groups/default.svg',
        'items' => [
            ['slug' => 'singers', 'label' => 'Singers'],
            ['slug' => 'djs', 'label' => 'DJs'],
            ['slug' => 'musicians', 'label' => 'Musicians'],
            ['slug' => 'dancers', 'label' => 'Dancers'],
            ['slug' => 'choreographers', 'label' => 'Choreographers'],
            ['slug' => 'music_producers', 'label' => 'Music Producers'],
        ],
    ],
    'shopping_retail' => [
        'label' => 'Shopping & Retail',
        'image' => 'images/influencer-niches/groups/default.svg',
        'items' => [
            ['slug' => 'retail_product_reviewers', 'label' => 'Product Reviewers'],
            ['slug' => 'haul_creators', 'label' => 'Haul Creators'],
            ['slug' => 'deal_hunters', 'label' => 'Deal Hunters'],
            ['slug' => 'shopping_influencers', 'label' => 'Shopping Influencers'],
            ['slug' => 'supermarket_grocery_creators', 'label' => 'Supermarket & Grocery Creators'],
        ],
    ],
    'kids_youth' => [
        'label' => 'Kids & Youth',
        'image' => 'images/influencer-niches/groups/default.svg',
        'items' => [
            ['slug' => 'kid_influencers', 'label' => 'Kid Influencers'],
            ['slug' => 'teen_creators', 'label' => 'Teen Creators'],
            ['slug' => 'student_life_creators', 'label' => 'Student Life Creators'],
            ['slug' => 'campus_influencers', 'label' => 'Campus Influencers'],
        ],
    ],
    'niche_emerging_segments' => [
        'label' => 'Niche / Emerging Segments',
        'image' => 'images/influencer-niches/groups/default.svg',
        'items' => [
            ['slug' => 'sustainability_eco_living', 'label' => 'Sustainability & Eco Living'],
            ['slug' => 'pet_influencers', 'label' => 'Pet Influencers'],
            ['slug' => 'farming_gardening', 'label' => 'Farming & Gardening'],
            ['slug' => 'diy_crafts', 'label' => 'DIY & Crafts'],
            ['slug' => 'photography_creators', 'label' => 'Photography'],
            ['slug' => 'interior_design', 'label' => 'Interior Design'],
            ['slug' => 'astrology_spirituality', 'label' => 'Astrology & Spirituality'],
            ['slug' => 'booktok_readers', 'label' => 'BookTok / Readers'],
            ['slug' => 'anime_pop_culture', 'label' => 'Anime & Pop Culture'],
            ['slug' => 'collectors_hobbyists', 'label' => 'Collectors & Hobbyists'],
        ],
    ],
];
