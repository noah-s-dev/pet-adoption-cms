-- Demo Data for Pet Adoption CMS
-- This file contains sample data to populate the database with realistic pet adoption information

-- Insert additional pet types
INSERT INTO pet_types (name, description) VALUES
('Reptiles', 'Snakes, lizards, turtles, and other reptiles'),
('Fish', 'Aquatic pets including tropical fish and goldfish'),
('Horses', 'Large animals including horses and ponies'),
('Farm Animals', 'Goats, pigs, chickens, and other farm animals');

-- Insert additional admin users
INSERT INTO admins (username, email, password_hash) VALUES
('sarah', 'sarah@petadoption.com', '$2y$10$HlPyV/SMOS9eKf3Fe/uEA.P3g8M205ErYds5rQ3HKYqtcDvLAXzS2'),
('mike', 'mike@petadoption.com', '$2y$10$HlPyV/SMOS9eKf3Fe/uEA.P3g8M205ErYds5rQ3HKYqtcDvLAXzS2'),
('lisa', 'lisa@petadoption.com', '$2y$10$HlPyV/SMOS9eKf3Fe/uEA.P3g8M205ErYds5rQ3HKYqtcDvLAXzS2');

-- Insert demo pets with realistic data
INSERT INTO pets (name, type_id, breed, age_years, age_months, gender, size, color, description, medical_notes, adoption_fee, photo_filename, is_featured, is_adopted, created_at, updated_at) VALUES
-- Dogs
('Buddy', 1, 'Golden Retriever', 2, 3, 'Male', 'Large', 'Golden', 'Buddy is a friendly and energetic Golden Retriever who loves to play fetch and go for long walks. He is great with children and other dogs. Buddy is house-trained and knows basic commands like sit, stay, and come.', 'Up to date on vaccinations, neutered, microchipped', 250.00, 'buddy_golden_retriever.jpg', 1, 0, NOW(), NOW()),
('Luna', 1, 'Husky', 1, 8, 'Female', 'Large', 'Black and White', 'Luna is a beautiful Siberian Husky with striking blue eyes. She is very active and loves to run. Luna would do best in a home with a large yard and an active family who can provide plenty of exercise.', 'Spayed, vaccinated, needs regular grooming', 300.00, 'luna_husky.jpg', 1, 0, NOW(), NOW()),
('Max', 1, 'Labrador Retriever', 3, 0, 'Male', 'Large', 'Black', 'Max is a gentle giant who loves to cuddle and give kisses. He is excellent with children and makes a great family pet. Max is very loyal and protective of his family.', 'Neutered, all vaccinations current, heartworm negative', 275.00, 'max_labrador.jpg', 0, 0, NOW(), NOW()),
('Bella', 1, 'Beagle', 1, 2, 'Female', 'Medium', 'Tri-color', 'Bella is a sweet and curious Beagle who loves to explore and sniff around. She has a great sense of smell and would make an excellent companion for someone who enjoys outdoor activities.', 'Spayed, vaccinated, microchipped', 200.00, 'bella_beagle.jpg', 0, 0, NOW(), NOW()),
('Rocky', 1, 'German Shepherd', 2, 6, 'Male', 'Large', 'Black and Tan', 'Rocky is a smart and loyal German Shepherd who is very protective of his family. He is well-trained and would make an excellent guard dog. Rocky loves to work and needs mental stimulation.', 'Neutered, vaccinated, trained in basic obedience', 350.00, 'rocky_german_shepherd.jpg', 0, 0, NOW(), NOW()),

-- Cats
('Whiskers', 2, 'Domestic Shorthair', 2, 0, 'Male', 'Medium', 'Orange Tabby', 'Whiskers is a friendly orange tabby who loves to sit in laps and purr. He is very affectionate and gets along well with other cats. Whiskers is litter box trained and loves to play with toys.', 'Neutered, vaccinated, FIV/FeLV negative', 100.00, 'whiskers_orange_tabby.jpg', 1, 0, NOW(), NOW()),
('Mittens', 2, 'Persian', 1, 6, 'Female', 'Medium', 'White', 'Mittens is a beautiful Persian cat with long, fluffy fur. She is very calm and gentle, perfect for a quiet home. Mittens loves to be brushed and will sit quietly for grooming sessions.', 'Spayed, vaccinated, needs regular grooming', 150.00, 'mittens_persian.jpg', 0, 0, NOW(), NOW()),
('Shadow', 2, 'Domestic Longhair', 3, 2, 'Male', 'Large', 'Black', 'Shadow is a mysterious black cat who loves to hide and play hide-and-seek. He is very playful and will entertain himself for hours. Shadow is independent but also enjoys cuddling on his own terms.', 'Neutered, vaccinated, microchipped', 125.00, 'shadow_black_cat.jpg', 0, 0, NOW(), NOW()),
('Fluffy', 2, 'Maine Coon', 1, 9, 'Female', 'Large', 'Brown Tabby', 'Fluffy is a majestic Maine Coon with beautiful markings. She is very social and loves to be around people. Fluffy is gentle with children and makes a great family pet.', 'Spayed, vaccinated, healthy', 200.00, 'fluffy_maine_coon.jpg', 0, 0, NOW(), NOW()),
('Tiger', 2, 'Domestic Shorthair', 4, 1, 'Male', 'Medium', 'Gray Tabby', 'Tiger is a wise older cat who has been through a lot. He is very patient and loving, perfect for a quiet home. Tiger enjoys sitting by windows and watching birds.', 'Neutered, vaccinated, healthy for age', 75.00, 'tiger_gray_tabby.jpg', 0, 0, NOW(), NOW()),

-- Rabbits
('Hoppy', 3, 'Holland Lop', 1, 3, 'Male', 'Small', 'Brown', 'Hoppy is an adorable Holland Lop bunny with floppy ears. He is very friendly and loves to be held. Hoppy is litter box trained and enjoys hopping around the house.', 'Neutered, vaccinated, healthy', 75.00, 'hoppy_holland_lop.jpg', 0, 0, NOW(), NOW()),
('Cotton', 3, 'Netherland Dwarf', 0, 8, 'Female', 'Small', 'White', 'Cotton is a tiny white bunny who is very sweet and gentle. She loves to eat fresh vegetables and hay. Cotton is perfect for someone who wants a small, low-maintenance pet.', 'Spayed, vaccinated, healthy', 60.00, 'cotton_netherland_dwarf.jpg', 0, 0, NOW(), NOW()),
('Thumper', 3, 'Rex', 2, 1, 'Male', 'Medium', 'Chocolate', 'Thumper is a beautiful Rex rabbit with soft, velvety fur. He is very active and loves to explore. Thumper enjoys playing with toys and running around in a safe area.', 'Neutered, vaccinated, healthy', 80.00, 'thumper_rex.jpg', 0, 0, NOW(), NOW()),

-- Birds
('Polly', 4, 'African Grey Parrot', 5, 0, 'Female', 'Medium', 'Gray', 'Polly is a very intelligent African Grey parrot who can mimic human speech. She is very social and loves to interact with her human family. Polly needs mental stimulation and lots of attention.', 'Healthy, no health issues', 500.00, 'polly_african_grey.jpg', 1, 0, NOW(), NOW()),
('Sunny', 4, 'Cockatiel', 2, 4, 'Male', 'Small', 'Yellow and Gray', 'Sunny is a cheerful cockatiel who loves to whistle and sing. He is very friendly and enjoys being out of his cage. Sunny is great for beginners who want a talking bird.', 'Healthy, no health issues', 150.00, 'sunny_cockatiel.jpg', 0, 0, NOW(), NOW()),
('Rio', 4, 'Macaw', 3, 2, 'Male', 'Large', 'Blue and Gold', 'Rio is a stunning blue and gold macaw with a big personality. He is very playful and loves to show off. Rio needs an experienced bird owner who can provide lots of attention and space.', 'Healthy, no health issues', 800.00, 'rio_macaw.jpg', 0, 0, NOW(), NOW()),

-- Small Animals
('Peanut', 5, 'Guinea Pig', 1, 2, 'Male', 'Small', 'Brown and White', 'Peanut is a friendly guinea pig who loves to squeak when he sees his favorite people. He enjoys fresh vegetables and hay. Peanut is great for children and makes a wonderful first pet.', 'Healthy, no health issues', 25.00, 'peanut_guinea_pig.jpg', 0, 0, NOW(), NOW()),
('Nibbles', 5, 'Hamster', 0, 6, 'Female', 'Small', 'Golden', 'Nibbles is a cute golden hamster who loves to run on her wheel and explore her cage. She is nocturnal and most active in the evening. Nibbles is perfect for someone who wants a low-maintenance pet.', 'Healthy, no health issues', 15.00, 'nibbles_hamster.jpg', 0, 0, NOW(), NOW()),
('Fuzzy', 5, 'Chinchilla', 2, 1, 'Male', 'Small', 'Gray', 'Fuzzy is a soft and fluffy chinchilla who loves to take dust baths. He is very gentle and enjoys being held. Fuzzy needs a cool environment and special care for his fur.', 'Healthy, no health issues', 100.00, 'fuzzy_chinchilla.jpg', 0, 0, NOW(), NOW()),

-- Reptiles
('Spike', 6, 'Bearded Dragon', 1, 8, 'Male', 'Medium', 'Tan', 'Spike is a friendly bearded dragon who loves to bask under his heat lamp. He is very docile and enjoys being handled. Spike is perfect for someone interested in reptiles.', 'Healthy, no health issues', 75.00, 'spike_bearded_dragon.jpg', 0, 0, NOW(), NOW()),
('Slither', 6, 'Ball Python', 2, 3, 'Female', 'Medium', 'Brown and Black', 'Slither is a beautiful ball python who is very calm and easy to handle. She is perfect for someone who wants a snake as a pet. Slither is not venomous and is great for beginners.', 'Healthy, no health issues', 120.00, 'slither_ball_python.jpg', 0, 0, NOW(), NOW()),

-- Fish
('Bubbles', 7, 'Goldfish', 1, 0, 'Unknown', 'Small', 'Orange', 'Bubbles is a beautiful orange goldfish who loves to swim around his tank. He is very hardy and perfect for beginners. Bubbles comes with his own tank and equipment.', 'Healthy, no health issues', 30.00, 'bubbles_goldfish.jpg', 0, 0, NOW(), NOW()),
('Neon', 7, 'Neon Tetra', 0, 4, 'Unknown', 'Small', 'Blue and Red', 'Neon is a colorful neon tetra who loves to school with other fish. He is very peaceful and perfect for community tanks. Neon is great for experienced fish keepers.', 'Healthy, no health issues', 8.00, 'neon_tetra.jpg', 0, 0, NOW(), NOW()),

-- Adopted pets (for demonstration)
('Daisy', 1, 'Cocker Spaniel', 1, 6, 'Female', 'Medium', 'Blonde', 'Daisy was adopted by the Smith family and is now living happily in her forever home. She loves going to the park and playing with her new siblings.', 'Adopted - no longer available', 0.00, 'daisy_cocker_spaniel.jpg', 0, 1, NOW(), NOW()),
('Mittens Jr', 2, 'Domestic Shorthair', 0, 9, 'Male', 'Small', 'Gray', 'Mittens Jr was adopted by a loving family and is now enjoying his new home. He loves to chase laser pointers and sleep in sunny spots.', 'Adopted - no longer available', 0.00, 'mittens_jr_gray_cat.jpg', 0, 1, NOW(), NOW());

-- Update some pets to be featured
UPDATE pets SET is_featured = 1 WHERE name IN ('Buddy', 'Luna', 'Whiskers', 'Polly');

-- Update some pets to be adopted
UPDATE pets SET is_adopted = 1 WHERE name IN ('Daisy', 'Mittens Jr');
