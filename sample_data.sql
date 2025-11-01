-- Sample data for Patterns BAE Art Selling Website
USE partten_bae;

-- Insert sample categories
INSERT INTO categories (name, description, status) VALUES
('Digital Art', 'Digital illustrations and artwork', 'active'),
('Custom Portraits', 'Personalized portrait artwork', 'active'),
('Abstract Art', 'Abstract and modern art pieces', 'active'),
('Nature Art', 'Nature and landscape artwork', 'active'),
('Minimalist', 'Clean and minimalist designs', 'active');

-- Insert sample products
INSERT INTO products (title, description, price, category_id, image, status) VALUES
('Custom Digital Portrait', 'Professional digital portrait created from your photo. High resolution, perfect for printing or digital use.', 49.99, 2, NULL, 'active'),
('Abstract Color Splash', 'Vibrant abstract artwork with bold colors and dynamic composition. Perfect for modern spaces.', 29.99, 3, NULL, 'active'),
('Nature Landscape', 'Beautiful landscape artwork featuring mountains and forests. Calming and peaceful design.', 39.99, 4, NULL, 'active'),
('Minimalist Logo Design', 'Clean and professional logo design perfect for businesses and personal branding.', 79.99, 5, NULL, 'active'),
('Digital Illustration Pack', 'Collection of 5 unique digital illustrations in various styles. Great for social media and marketing.', 99.99, 1, NULL, 'active'),
('Custom Wedding Art', 'Personalized wedding artwork featuring your special day. Perfect as a gift or keepsake.', 89.99, 2, NULL, 'active'),
('Modern Abstract', 'Contemporary abstract art with geometric shapes and modern color palette.', 59.99, 3, NULL, 'active'),
('Ocean Waves', 'Serene ocean artwork with beautiful wave patterns. Perfect for relaxation spaces.', 34.99, 4, NULL, 'active');

-- Insert sample FAQ
INSERT INTO faq (question, answer, category, status) VALUES
('How do I upload my custom photo?', 'You can upload your custom photo on the product detail page. Click the "Upload Custom Photo" section and select your image file. We accept JPG, PNG, GIF, and WebP formats up to 10MB.', 'General', 'active'),
('What file formats do you provide?', 'We provide high-resolution digital files in multiple formats including JPG, PNG, and PDF. You can download your files immediately after purchase.', 'Downloads', 'active'),
('How long does it take to create custom art?', 'Most custom artwork is completed within 2-5 business days. Complex projects may take up to 7 days. You will receive an email notification when your order is ready.', 'Orders', 'active'),
('Can I request revisions?', 'Yes! We offer one free revision for custom artwork. Additional revisions may incur a small fee. Contact us within 7 days of delivery to request changes.', 'Custom Art', 'active'),
('What payment methods do you accept?', 'We accept all major credit cards, PayPal, and Stripe. All payments are processed securely through our encrypted payment system.', 'Payment', 'active'),
('Do you offer refunds?', 'We offer a 30-day money-back guarantee for all digital products. If you are not satisfied with your purchase, contact us for a full refund.', 'Refunds', 'active');

-- Insert sample testimonials
INSERT INTO testimonials (user_id, product_id, rating, comment, status) VALUES
(1, 1, 5, 'Amazing custom portrait! The artist captured every detail perfectly. Highly recommended!', 'approved'),
(1, 2, 4, 'Beautiful abstract art. The colors are vibrant and the quality is excellent.', 'approved'),
(1, 3, 5, 'Love my nature landscape! It looks great in my living room.', 'approved');

-- Insert sample settings
INSERT INTO settings (key_name, value) VALUES
('site_name', 'Patterns BAE'),
('site_description', 'Custom Art Selling Platform - Discover and purchase unique custom art pieces'),
('contact_email', 'admin@parttenbae.com'),
('contact_phone', '+1 (555) 123-4567'),
('address', '123 Art Street, Creative City, CC 12345'),
('currency', 'USD'),
('tax_rate', '10'),
('payment_gateway', 'razorpay'),
('max_file_size', '10'),
('allowed_file_types', 'jpg,jpeg,png,gif,webp'),
('session_timeout', '60'),
('enable_csrf', '1'),
('from_email', 'noreply@parttenbae.com'),
('from_name', 'Patterns BAE');
