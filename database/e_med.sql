-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Aug 17, 2025 at 04:37 PM
-- Server version: 10.4.32-MariaDB
-- PHP Version: 8.2.12

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `e_med`
--

-- --------------------------------------------------------

--
-- Table structure for table `cart_items`
--

CREATE TABLE `cart_items` (
  `cart_item_id` int(11) NOT NULL,
  `customer_id` int(11) DEFAULT NULL,
  `product_id` int(11) DEFAULT NULL,
  `quantity` int(11) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Table structure for table `customers`
--

CREATE TABLE `customers` (
  `customer_id` int(11) NOT NULL,
  `first_name` varchar(100) NOT NULL,
  `last_name` varchar(100) NOT NULL,
  `email` varchar(100) NOT NULL,
  `password_hash` varchar(255) NOT NULL,
  `phone_number` varchar(15) DEFAULT NULL,
  `address` text DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Table structure for table `orders`
--

CREATE TABLE `orders` (
  `order_id` int(11) NOT NULL,
  `customer_id` int(11) DEFAULT NULL,
  `prescription_id` int(11) DEFAULT NULL,
  `total_amount` decimal(10,2) DEFAULT NULL,
  `payment_method` varchar(50) DEFAULT NULL,
  `delivery_method` varchar(50) DEFAULT NULL,
  `status` enum('pending','processing','completed','cancelled') DEFAULT 'pending',
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Table structure for table `order_items`
--

CREATE TABLE `order_items` (
  `order_item_id` int(11) NOT NULL,
  `order_id` int(11) DEFAULT NULL,
  `product_id` int(11) DEFAULT NULL,
  `quantity` int(11) DEFAULT NULL,
  `price_at_purchase` decimal(10,2) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Table structure for table `prescriptions`
--

CREATE TABLE `prescriptions` (
  `prescription_id` int(11) NOT NULL,
  `customer_id` int(11) DEFAULT NULL,
  `file_path` varchar(255) DEFAULT NULL,
  `status` enum('pending','approved','rejected') DEFAULT 'pending',
  `uploaded_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `reviewed_by` int(11) DEFAULT NULL,
  `notes` text DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Table structure for table `products`
--

CREATE TABLE `products` (
  `product_id` int(11) NOT NULL,
  `name` varchar(100) NOT NULL,
  `description` text DEFAULT NULL,
  `category` varchar(50) DEFAULT NULL,
  `price` decimal(10,2) NOT NULL,
  `quantity_in_stock` int(11) DEFAULT 0,
  `image` varchar(255) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `products`
--

INSERT INTO `products` (`product_id`, `name`, `description`, `category`, `price`, `quantity_in_stock`, `image`) VALUES
(1, 'Paracetamol 500mg Tablets', 'Paracetamol is a widely used pain reliever and fever reducer, gentle on the stomach and ideal for headaches, flu and general aches.', 'Pain Relief', 120.00, 100, 'assets/img/Products/paracetamol.jpg'),
(2, 'Ibuprofen 400mg Tablets', 'Ibuprofen is a non‑steroidal anti‑inflammatory drug (NSAID) that relieves pain, inflammation and fever—effective for muscle aches and arthritis.', 'Pain Relief', 200.00, 80, 'assets/img/Products/ibuprofen.jpg'),
(3, 'Aspirin 500mg Tablets', 'Low‑dose aspirin is used to relieve minor aches and may be used under doctor’s advice for cardiovascular protection.', 'Pain Relief', 150.00, 60, 'assets/img/Products/aspirin.jpg'),
(4, 'Naproxen 250mg Tablets', 'Naproxen is an NSAID that helps reduce inflammation, fevers and moderate pain such as menstrual cramps or toothache.', 'Pain Relief', 250.00, 50, 'assets/img/Products/naproxen.jpg'),
(5, 'Vitamin C 1000mg Tablet', 'Vitamin C supports immune function, skin health and antioxidant protection—ideal during flu season or stress.', 'Vitamins', 950.00, 80, 'assets/img/Products/vitamin_c.jpg'),
(6, 'Vitamin D3 1000IU Capsule', 'Vitamin D3 helps maintain bone strength and supports immune health; especially useful when sunlight exposure is low.', 'Vitamins', 600.00, 120, 'assets/img/Products/vitamin_d3.jpg'),
(7, 'Multivitamin For Women', 'Comprehensive daily multivitamin tailored for women, containing iron, calcium and B‑complex vitamins for overall health.', 'Vitamins', 1550.00, 70, 'assets/img/Products/womens_multivitamin.jpg'),
(8, 'Omega‑3 Fish Oil Capsules', 'High‑quality omega‑3 supplement rich in EPA and DHA to support heart, brain and joint health.', 'Vitamins', 2200.00, 60, 'assets/img/Products/fish_oil.jpg'),
(9, 'Calcium Carbonate 500mg', 'Calcium supplement for bone and dental health, often combined with vitamin D to support absorption.', 'Vitamins', 700.00, 90, 'assets/img/Products/calcium.jpg'),
(10, 'Loperamide 2mg Tablets', 'Loperamide is an antidiarrheal medicine that effectively slows bowel movements to treat acute diarrhea.', 'Digestive', 300.00, 100, 'assets/img/Products/loperamide.jpg'),
(11, 'Oral Rehydration Salts', 'Rehydration solution with electrolytes to prevent dehydration during diarrhea or vomiting, especially in children.', 'Digestive', 200.00, 150, 'assets/img/Products/ors.jpg'),
(12, 'Omeprazole 20mg Capsules', 'Proton‐pump inhibitor used for relief of heartburn, acid reflux and gastric ulcers by reducing stomach acid.', 'Digestive', 700.00, 70, 'assets/img/Products/omeprazole.jpg'),
(13, 'Magnesium Hydroxide Suspension', 'Liquid antacid and laxative that helps relieve indigestion and constipation with gentle action.', 'Digestive', 450.00, 60, 'assets/img/Products/magnesium_hydroxide.jpg'),
(14, 'Cetirizine 10mg Tablets', 'Antihistamine used to relieve allergy symptoms like runny nose, sneezing, itching and hives, without causing drowsiness.', 'Allergy', 250.00, 90, 'assets/img/Products/cetirizine.jpg'),
(15, 'Loradatine 10mg Tablets', 'Non‑drowsy antihistamine for long‑lasting relief of seasonal allergies, runny nose and itchy eyes.', 'Allergy', 300.00, 80, 'assets/img/Products/loratadine.jpg'),
(16, 'Chlorpheniramine 4mg Tablets', 'First‑generation antihistamine effective for allergic rhinitis and hay fever; may cause mild sedation.', 'Allergy', 180.00, 100, 'assets/img/Products/chlorpheniramine.jpg'),
(17, 'Fluticasone Nasal Spray', 'Steroid nasal spray for allergy relief, helps reduce nasal congestion, sneezing and itching with daily use.', 'Allergy', 1200.00, 50, 'assets/img/Products/fluticasone.jpg'),
(18, 'Guaifenesin Syrup 100ml', 'Expectorant syrup that helps loosen mucus in chest coughs, making it easier to cough up and breathe comfortably.', 'Cough & Cold', 350.00, 100, 'assets/img/Products/guaifenesin.jpg'),
(19, 'Dextromethorphan Syrup 100ml', 'Cough suppressant for dry, irritating coughs; helps reduce the urge to cough at night or during the day.', 'Cough & Cold', 320.00, 90, 'assets/img/Products/dextromethorphan.jpg'),
(20, 'Chlorhexidine Mouthwash 500ml', 'Antiseptic mouthwash that helps reduce plaque, treat gum inflammation and freshen breath.', 'Oral Care', 900.00, 70, 'assets/img/Products/chlorhexidine.jpg'),
(21, 'Dentifrice Fluoride Toothpaste', 'Fluoride toothpaste that helps prevent cavities, strengthens enamel and promotes fresh breath.', 'Oral Care', 250.00, 150, 'assets/img/Products/toothpaste.jpg'),
(22, 'Hydrocortisone 1% Cream', 'Topical corticosteroid cream used for relief of mild eczema, insect bites and skin irritation or rashes.', 'Skin Care', 450.00, 60, 'assets/img/Products/hydrocortisone.jpg'),
(23, 'Aloe Vera Gel 100g', 'Soothing gel that moisturizes, heals minor burns and relieves itchy or sun‑burned skin naturally.', 'Skin Care', 350.00, 120, 'assets/img/Products/aloe_vera.jpg'),
(24, 'Calamine Lotion 100ml', 'Cooling lotion to soothe itchy skin, rashes or sunburn; often used in hot tropical climates.', 'Skin Care', 280.00, 110, 'assets/img/Products/calamine.jpg'),
(25, 'First Aid Antiseptic Cream', 'Broad‑spectrum antibiotic ointment for minor cuts, scrapes and insect bites to prevent infection.', 'First Aid', 400.00, 100, 'assets/img/Products/antiseptic_cream.jpg'),
(26, 'Bandage Roll 5cm x 4m', 'Sterile fabric bandage roll for wrapping wounds or supporting sprains; breathable and durable.', 'First Aid', 150.00, 200, 'assets/img/Products/bandage_roll.jpg'),
(27, 'Vitamin B‑Complex Tablet', 'Balanced B‑vitamin complex to support energy metabolism, nerve function and red blood cell production.', 'Vitamins', 1250.00, 75, 'assets/img/Products/b_complex.jpg'),
(28, 'Iron + Folic Acid Tablets', 'Combination supplement useful for anemia prevention and overall maternal health support.', 'Vitamins', 800.00, 60, 'assets/img/Products/iron_folic.jpg'),
(29, 'Fish Oil + Vitamin E Capsule', 'Combination capsule offering omega‑3 fatty acids with antioxidant protection to support cardiovascular health.', 'Vitamins', 2300.00, 50, 'assets/img/Products/fishoil_vite.jpg'),
(30, 'Probiotic Capsules 30ct', 'Probiotic supplement promoting gut flora balance and digestive health, helpful after antibiotics.', 'Digestive', 1800.00, 70, 'assets/img/Products/probiotic.jpg'),
(31, 'Salbutamol Inhaler 100mcg', 'Reliever inhaler for asthma and bronchospasm symptoms, providing quick ease of breathing.', 'Respiratory', 1800.00, 40, 'assets/img/Products/salbutamol.jpg'),
(32, 'Nebulizer Solution Saline 10ml', 'Sterile saline solution used in nebulizers to moisturize and clear airways during respiratory therapy.', 'Respiratory', 300.00, 120, 'assets/img/Products/nebulesaline.jpg'),
(33, 'Antacid Chewable Tablets', 'Chewable antacid for quick relief of heartburn and indigestion by neutralizing gastric acid.', 'Digestive', 280.00, 100, 'assets/img/Products/antacid_chewable.jpg'),
(34, 'Lactase Enzyme Drops 30ml', 'Digestive enzyme drops to help those with lactose intolerance digest dairy more comfortably.', 'Digestive', 950.00, 55, 'assets/img/Products/lactase.jpg'),
(35, 'Oral Rehydration Powder 500g', 'Bulk ORS powder for home use during diarrheal illness—restores electrolytes and hydration efficiently.', 'Digestive', 1800.00, 80, 'assets/img/Products/ors_powder.jpg'),
(36, 'Herbal Cough Syrup 100ml', 'Traditional herbal syrup with honey and ginger to soothe throat irritation and mild coughs naturally.', 'Cough & Cold', 750.00, 70, 'assets/img/Products/herbal_cough.jpg'),
(37, 'Nasal Saline Spray 20ml', 'Isotonic saline spray to relieve nasal congestion and dryness; suitable for daily misting.', 'Respiratory', 450.00, 100, 'assets/img/Products/nasal_spray.jpg'),
(38, 'Pain Balm Cream 25g', 'Topical analgesic balm with menthol and camphor to relieve muscle and joint pain on contact.', 'Pain Relief', 320.00, 140, 'assets/img/Products/pain_balm.jpg'),
(39, 'Euphoric Aloe Moisturizer 200ml', 'Fragrance‑free aloe moisturizer for dry skin, eczema‑prone areas and daily hydration.', 'Skin Care', 650.00, 90, 'assets/img/Products/aloemoisture.jpg'),
(40, 'Medicated Shampoo 200ml', 'Shampoo containing ketoconazole to control dandruff and fungal scalp conditions.', 'Skin Care', 1200.00, 60, 'assets/img/Products/medshampoo.jpg'),
(41, 'Children\'s Paracetamol Syrup 100ml', 'Child‑friendly paracetamol syrup for fever and pain relief with cherry flavor, gentle formulation.', 'Pain Relief', 260.00, 110, 'assets/img/Products/child_paracetamol.jpg'),
(42, 'Children\'s Vitamin Syrup 120ml', 'Multivitamin syrup with vitamin C, D and zinc to support immunity and growth in children.', 'Vitamins', 1400.00, 85, 'assets/img/Products/child_vitamin.jpg'),
(43, 'Yeast Infection Cream 30g', 'Antifungal cream to treat yeast infection symptoms with clotrimazole for relief of itching and irritation.', 'Skin Care', 650.00, 50, 'assets/img/Products/clotrimazole.jpg'),
(44, 'Diabetic Foot Cream 50g', 'Medicated foot cream with urea and glycerin to moisturize dry, cracked skin common in diabetes patients.', 'Diabetes', 1100.00, 45, 'assets/img/Products/diabetic_foot.jpg'),
(45, 'Metformin 500mg Tablets', 'First‑line medication for type 2 diabetes, improves insulin sensitivity and controls blood sugar levels.', 'Diabetes', 950.00, 70, 'assets/img/Products/metformin.jpg'),
(46, 'Gliclazide 80mg Tablets', 'Oral diabetes medication to lower blood sugar by stimulating insulin release from pancreas.', 'Diabetes', 1100.00, 60, 'assets/img/Products/gliclazide.jpg'),
(47, 'Glucose Tablets 4g', 'Chewable glucose tablets used for quick raising of blood sugar in diabetic hypoglycemia emergencies.', 'Diabetes', 400.00, 100, 'assets/img/Products/glucose_tablets.jpg'),
(48, 'Thyroxine 50mcg Tablets', 'Thyroid hormone replacement used to treat hypothyroidism by normalizing metabolism.', 'Hormones', 850.00, 50, 'assets/img/Products/thyroxine.jpg'),
(49, 'Iron + Zinc Syrup 120ml', 'Liquid supplement combining iron and zinc to support healthy blood levels and immune defense.', 'Vitamins', 1400.00, 65, 'assets/img/Products/iron_zinc.jpg'),
(50, 'Cough Drops Menthol Pack', 'Lozenges to soothe sore throat, suppress cough and provide menthol comfort on contact.', 'Cough & Cold', 220.00, 130, 'assets/img/Products/lozenges.jpg'),
(51, 'Energy Drink Electro‑Hydration 330ml', 'Electrolyte enriched drink to aid recovery from dehydration and boost energy during illness.', 'Digestive', 300.00, 120, 'assets/img/Products/energy_drink.jpg'),
(52, 'Antiseptic Wipes 50pcs', 'Pre‑moistened antiseptic wipes to clean wounds or hands when soap and water are unavailable.', 'First Aid', 350.00, 200, 'assets/img/Products/antiseptic_wipes.jpg'),
(53, 'Loratadine 10mg Tablets', 'Non‑drowsy antihistamine used to relieve sneezing, runny nose, and itchy watery eyes due to seasonal allergies.', 'Allergy', 300.00, 90, 'assets/img/Products/loratadine.jpg'),
(54, 'Fexofenadine 180mg Tablets', 'Seasonal allergy relief for sneezing, itching and hives without causing drowsiness—fast acting for daytime use.', 'Allergy', 350.00, 85, 'assets/img/Products/fexofenadine.jpg'),
(55, 'Diphenhydramine 25mg Tablets', 'First‑generation antihistamine for severe allergy symptoms and short‑term insomnia due to its sedative effect.', 'Allergy', 220.00, 75, 'assets/img/Products/diphenhydramine.jpg'),
(56, 'Pseudoephedrine 60mg Tablets', 'Fast‑acting decongestant to relieve nasal congestion and sinus pressure; behind‑the‑counter in many pharmacies.', 'Cold & Cough', 400.00, 60, 'assets/img/Products/pseudoephedrine.jpg'),
(57, 'Oxymetazoline Nasal Spray 15ml', 'Topical nasal decongestant that shrinks swollen blood vessels in nasal passages for quick relief from congestion.', 'Cold & Cough', 500.00, 70, 'assets/img/Products/oxymetazoline.jpg'),
(58, 'Saline Nasal Spray 20ml', 'Isotonic saline spray to moisturize nasal passages and relieve dryness or congestion; safe for daily use.', 'Respiratory', 450.00, 120, 'assets/img/Products/saline_nasal_spray.jpg'),
(59, 'Dextromethorphan + Guaifenesin Syrup 100ml', 'Combination syrup that both suppresses cough reflex and loosens mucus for improved cough relief.', 'Cough & Cold', 380.00, 80, 'assets/img/Products/cough_combo.jpg'),
(60, 'Chloraseptic Sore Throat Spray 30ml', 'Local anesthetic spray to relieve sore throat pain quickly; also reduces mild throat irritation.', 'Cough & Cold', 550.00, 60, 'assets/img/Products/chloraseptic.jpg'),
(61, 'Dimenhydrinate 50mg Tablets', 'Motion sickness prevention; helps relieve nausea, vomiting and dizziness during travel.', 'Digestive', 350.00, 65, 'assets/img/Products/dimenhydrinate.jpg'),
(62, 'Famotidine 20mg Tablets', 'H2 antihistamine used to reduce stomach acid, relieve heartburn and manage occasional dyspepsia.', 'Digestive', 480.00, 70, 'assets/img/Products/famotidine.jpg'),
(63, 'Bisacodyl 5mg Tablets', 'Stimulant laxative to relieve occasional constipation; gentle bowel movement action overnight.', 'Digestive', 300.00, 95, 'assets/img/Products/bisacodyl.jpg'),
(64, 'Docusate Sodium 100mg Capsules', 'Stool softener recommended for patients who need gentle relief from constipation without straining.', 'Digestive', 310.00, 80, 'assets/img/Products/docusate.jpg'),
(65, 'Bismuth Subsalicylate 262mg Tablets', 'Common antidiarrheal and stomach remedy; helps settle nausea, indigestion and diarrhea.', 'Digestive', 420.00, 85, 'assets/img/Products/bismuth.jpg'),
(66, 'Milk of Magnesia Suspension 120ml', 'Liquid antacid and mild laxative; neutralizes acid and softens stool for constipation relief.', 'Digestive', 300.00, 90, 'assets/img/Products/mom.jpg'),
(67, 'Simethicone 80mg Chewable Tablets', 'Used to relieve bloating, gas and discomfort due to excess intestinal gas.', 'Digestive', 280.00, 110, 'assets/img/Products/simethicone.jpg'),
(68, 'Pepcid Complete Tablets', 'Combination of antacid and H2 inhibitor to relieve heartburn, acid indigestion, and sour stomach.', 'Digestive', 550.00, 75, 'assets/img/Products/pepcid.jpg'),
(69, 'Clotrimazole 1% Cream 20g', 'Antifungal cream used for treatment of skin infections such as athlete’s foot, ringworm or jock itch.', 'Skin Care', 620.00, 80, 'assets/img/Products/clotrimazole.jpg'),
(70, 'Miconazole 2% Cream 30g', 'Topical antifungal treatment effective for yeast infections, ringworm and skin fungal irritations.', 'Skin Care', 650.00, 75, 'assets/img/Products/miconazole.jpg'),
(71, 'Terbinafine 1% Cream 15g', 'Effective antifungal cream used to treat athlete’s foot and other dermatophyte fungal skin infections.', 'Skin Care', 700.00, 60, 'assets/img/Products/terbinafine.jpg'),
(72, 'Bacitracin Antibiotic Ointment 20g', 'Triple‑antibiotic ointment for minor cuts, scrapes or burns to prevent infection and promote healing.', 'First Aid', 400.00, 100, 'assets/img/Products/bacitracin.jpg'),
(73, 'Triple Antibiotic Ointment 20g', 'Combination of bacitracin, neomycin and polymyxin B for enhanced protection against wound infection.', 'First Aid', 420.00, 80, 'assets/img/Products/triple_ab.jpg'),
(74, 'Hand Sanitizer Gel 250ml', 'Alcohol-based sanitizer to kill 99.9% of germs on hands without water; ideal for hygiene on the go.', 'Personal Care', 380.00, 150, 'assets/img/Products/hand_sanitizer.jpg'),
(75, 'Aloe Vera Gel 200g', 'Soothes sunburn, irritation and dry skin; natural moisturizer with cooling and healing properties.', 'Personal Care', 350.00, 120, 'assets/img/Products/aloe_gel.jpg'),
(76, 'Lip Balm with SPF 15', 'Protects lips from sun exposure while moisturizing; ideal for daily use and dry climates.', 'Personal Care', 250.00, 140, 'assets/img/Products/lip_balm.jpg'),
(77, 'Siddhalepa Ayurvedic Balm 25g', 'Popular Sri Lankan herbal balm for muscle aches, headaches and nasal congestion relief with eucalyptus oil.', 'Pain Relief', 300.00, 110, 'assets/img/Products/siddhalepa.jpg'),
(78, 'Vick\'s VapoRub 50g', 'Topical rub used to relieve cough and muscle discomfort with vapors of menthol, camphor and eucalyptus.', 'Cough & Cold', 450.00, 130, 'assets/img/Products/vapourub.jpg'),
(79, 'Neosporin Antibiotic Cream 15g', 'Over‑the‑counter antibiotic cream for minor cuts, burns and insect bites containing neomycin/bacitracin/polymyxin.', 'Skin Care', 430.00, 90, 'assets/img/Products/neosporin.jpg'),
(80, 'Petroleum Jelly 100g', 'Multipurpose ointment to protect skin, lock in moisture and heal dry or cracked skin.', 'Skin Care', 220.00, 150, 'assets/img/Products/petroleum_jelly.jpg'),
(81, 'Epsom Salt 500g', 'Magnesium sulfate crystals used in baths to ease muscle pain, reduce swelling, and relieve stress.', 'Personal Care', 320.00, 100, 'assets/img/Products/epsom_salt.jpg'),
(82, 'Gaviscon Tablets 10pk', 'Antacid to neutralize stomach acid and relieve heartburn and indigestion quickly.', 'Digestive', 400.00, 95, 'assets/img/Products/gaviscon.jpg'),
(83, 'Meclizine 25mg Tablets', 'Antiemetic used to prevent nausea, vomiting and dizziness associated with motion sickness.', 'Digestive', 360.00, 70, 'assets/img/Products/meclizine.jpg'),
(84, 'Lubricating Eye Drops 10ml', 'Lubricant eye drops to relieve dryness and irritation caused by long hours of screen use or dry air.', 'Eye Care', 380.00, 120, 'assets/img/Products/eye_drops.jpg'),
(85, 'Lubricating Eye Gel 10g', 'Thicker eye gel for overnight relief of dry, irritated eyes; provides long-lasting hydration.', 'Eye Care', 420.00, 80, 'assets/img/Products/eye_gel.jpg'),
(86, 'Hydrocortisone 1% Cream 20g', 'Topical corticosteroid cream to reduce inflammation, itching and allergic skin reactions.', 'Skin Care', 450.00, 90, 'assets/img/Products/hydrocortisone.jpg'),
(87, 'Benzocaine Oral Gel 10g', 'Topical anesthetic gel used to relieve toothache, sore gums or mouth ulcers comfortably.', 'Oral Care', 370.00, 100, 'assets/img/Products/benzocaine.jpg'),
(88, 'Fluoride Toothpaste 100g', 'Helps prevent cavities, strengthen enamel and promote fresh breath with fluoride protection.', 'Oral Care', 280.00, 130, 'assets/img/Products/toothpaste2.jpg'),
(89, 'Chlorhexidine 0.12% Mouthwash 500ml', 'Antiseptic rinse to reduce oral bacteria, fight gum disease, plaque and freshen breath.', 'Oral Care', 900.00, 80, 'assets/img/Products/chlorhexidine2.jpg'),
(90, 'Sunscreen Lotion SPF 30 100ml', 'Broad‑spectrum sunscreen to protect skin from UVA/UVB rays; water-resistant and skin-friendly.', 'Skin Care', 750.00, 70, 'assets/img/Products/sunscreen.jpg'),
(91, 'Insect Repellent Spray 100ml', 'DEET‑based or natural repellent spray to protect against mosquitoes and biting insects.', 'Personal Care', 490.00, 140, 'assets/img/Products/insect_repellent.jpg'),
(92, 'Zinc Oxide Ointment 50g', 'Skin protectant and mild antiseptic for diaper rash, minor irritations or skin moisture barrier support.', 'Skin Care', 280.00, 120, 'assets/img/Products/zinc_oxide.jpg'),
(93, 'Melatonin 3mg Tablets 30ct', 'Sleep aid supplement to support natural sleep cycles; useful occasionally for insomnia or jet lag.', 'Vitamins', 650.00, 75, 'assets/img/Products/melatonin.jpg'),
(94, 'Emergen-C Effervescent 1000mg 10pk', 'Vitamin C powder tablets mixed in water to boost immunity, hydration and recovery during colds.', 'Vitamins', 1200.00, 90, 'assets/img/Products/emergenc.jpg'),
(95, 'Probiotic Chewable Tablets 30ct', 'Chewable probiotic supplement to promote gut flora balance for digestive wellness.', 'Digestive', 1850.00, 65, 'assets/img/Products/probiotic2.jpg'),
(96, 'Electrolyte Rehydration Powder 500g', 'Rehydration powder to replenish electrolytes and fluids during dehydration or illness.', 'Digestive', 800.00, 110, 'assets/img/Products/electrolyte_powder.jpg'),
(97, 'Cradle Cap Baby Oil 200ml', 'Gentle baby oil for scalp soothing and cradle cap; mild formulation suitable for infants.', 'Personal Care', 520.00, 80, 'assets/img/Products/baby_oil.jpg'),
(98, 'Aspirin 325mg Tablets', 'Salicylic acid derivative used for relief of minor aches, fever and sometimes under low‑dose regimen for heart health.', 'Pain Relief', 280.00, 85, 'assets/img/Products/aspirin2.jpg');

-- --------------------------------------------------------

--
-- Table structure for table `staff`
--

CREATE TABLE `staff` (
  `staff_id` int(11) NOT NULL,
  `first_name` varchar(100) NOT NULL,
  `last_name` varchar(100) NOT NULL,
  `email` varchar(100) NOT NULL,
  `password_hash` varchar(255) NOT NULL,
  `role` enum('admin','pharmacist') NOT NULL,
  `phone_number` varchar(15) DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `staff`
--

INSERT INTO `staff` (`staff_id`, `first_name`, `last_name`, `email`, `password_hash`, `role`, `phone_number`, `created_at`, `updated_at`) VALUES
(1, 'Admin', 'User', 'admin@emed.com', '$2y$12$63lBt4Wl0V2NZSNQBmXcmeH9MeymKHRYkDiSkxbvGBdMg.HJFf5IS', 'admin', '0770000001', '2025-08-05 06:30:41', '2025-08-05 06:30:41'),
(2, 'Pharmacist', 'User', 'pharmacist@emed.com', '$2y$12$DSmlcmgHtBVuLkYQBVjUFO9OkAnGYRlfreYtN/lau64X3/VdJm7ly', 'pharmacist', '0770000002', '2025-08-05 06:30:41', '2025-08-05 06:30:41');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `cart_items`
--
ALTER TABLE `cart_items`
  ADD PRIMARY KEY (`cart_item_id`),
  ADD KEY `customer_id` (`customer_id`),
  ADD KEY `product_id` (`product_id`);

--
-- Indexes for table `customers`
--
ALTER TABLE `customers`
  ADD PRIMARY KEY (`customer_id`),
  ADD UNIQUE KEY `email` (`email`);

--
-- Indexes for table `orders`
--
ALTER TABLE `orders`
  ADD PRIMARY KEY (`order_id`),
  ADD KEY `customer_id` (`customer_id`),
  ADD KEY `prescription_id` (`prescription_id`);

--
-- Indexes for table `order_items`
--
ALTER TABLE `order_items`
  ADD PRIMARY KEY (`order_item_id`),
  ADD KEY `order_id` (`order_id`),
  ADD KEY `product_id` (`product_id`);

--
-- Indexes for table `prescriptions`
--
ALTER TABLE `prescriptions`
  ADD PRIMARY KEY (`prescription_id`),
  ADD KEY `customer_id` (`customer_id`),
  ADD KEY `reviewed_by` (`reviewed_by`);

--
-- Indexes for table `products`
--
ALTER TABLE `products`
  ADD PRIMARY KEY (`product_id`);

--
-- Indexes for table `staff`
--
ALTER TABLE `staff`
  ADD PRIMARY KEY (`staff_id`),
  ADD UNIQUE KEY `email` (`email`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `cart_items`
--
ALTER TABLE `cart_items`
  MODIFY `cart_item_id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `customers`
--
ALTER TABLE `customers`
  MODIFY `customer_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=9;

--
-- AUTO_INCREMENT for table `orders`
--
ALTER TABLE `orders`
  MODIFY `order_id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `order_items`
--
ALTER TABLE `order_items`
  MODIFY `order_item_id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `prescriptions`
--
ALTER TABLE `prescriptions`
  MODIFY `prescription_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;

--
-- AUTO_INCREMENT for table `products`
--
ALTER TABLE `products`
  MODIFY `product_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=105;

--
-- AUTO_INCREMENT for table `staff`
--
ALTER TABLE `staff`
  MODIFY `staff_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- Constraints for dumped tables
--

--
-- Constraints for table `cart_items`
--
ALTER TABLE `cart_items`
  ADD CONSTRAINT `cart_items_ibfk_1` FOREIGN KEY (`customer_id`) REFERENCES `customers` (`customer_id`),
  ADD CONSTRAINT `cart_items_ibfk_2` FOREIGN KEY (`product_id`) REFERENCES `products` (`product_id`);

--
-- Constraints for table `orders`
--
ALTER TABLE `orders`
  ADD CONSTRAINT `orders_ibfk_1` FOREIGN KEY (`customer_id`) REFERENCES `customers` (`customer_id`),
  ADD CONSTRAINT `orders_ibfk_2` FOREIGN KEY (`prescription_id`) REFERENCES `prescriptions` (`prescription_id`);

--
-- Constraints for table `order_items`
--
ALTER TABLE `order_items`
  ADD CONSTRAINT `order_items_ibfk_1` FOREIGN KEY (`order_id`) REFERENCES `orders` (`order_id`),
  ADD CONSTRAINT `order_items_ibfk_2` FOREIGN KEY (`product_id`) REFERENCES `products` (`product_id`);

--
-- Constraints for table `prescriptions`
--
ALTER TABLE `prescriptions`
  ADD CONSTRAINT `prescriptions_ibfk_1` FOREIGN KEY (`customer_id`) REFERENCES `customers` (`customer_id`),
  ADD CONSTRAINT `prescriptions_ibfk_2` FOREIGN KEY (`reviewed_by`) REFERENCES `staff` (`staff_id`);
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
