-- UnityCare NGO Management System - Sample Seed Data
-- Run AFTER schema.sql. Provides realistic demo data stored in MySQL.
USE ngo_management;

-- Demo users (passwords: donor123 / volunteer123)
INSERT INTO users (username, password, role, name, email, phone) VALUES
('donor', '$2y$10$VMYSRFGGCrQHisSwp/tvnep7DtVcwQVCKaz0r70Pb63zep0jftFCm', 'donor', 'Rajesh Kumar', 'rajesh@example.com', '+91-9811122233'),
('priya', '$2y$10$VMYSRFGGCrQHisSwp/tvnep7DtVcwQVCKaz0r70Pb63zep0jftFCm', 'donor', 'Priya Sharma', 'priya@example.com', '+91-9822233344'),
('volunteer', '$2y$10$eCO9ia4OLALhUIFbpiYHBe4o9xBNL.t8y.OHeOEhTBXtiRE16u88O', 'volunteer', 'Amit Verma', 'amit@example.com', '+91-9833344455'),
('sneha', '$2y$10$eCO9ia4OLALhUIFbpiYHBe4o9xBNL.t8y.OHeOEhTBXtiRE16u88O', 'volunteer', 'Sneha Patel', 'sneha@example.com', '+91-9844455566');

-- Sample campaigns
INSERT INTO campaigns (title, description, goal_amount, received_amount, status, start_date, end_date) VALUES
('Education for Every Child', 'Providing school supplies, uniforms, and tuition support to underprivileged children across rural India. Help us ensure no child is denied the right to education.', 1000000.00, 450000.00, 'active', '2026-01-01', '2026-12-31'),
('Clean Water Initiative', 'Installing water purification systems and digging borewells in drought-affected villages to provide safe drinking water to thousands of families.', 750000.00, 620000.00, 'active', '2026-02-15', '2026-10-30'),
('Healthcare for Rural Communities', 'Mobile medical camps providing free check-ups, medicines, and health awareness programs in remote areas with limited healthcare access.', 500000.00, 500000.00, 'completed', '2025-06-01', '2026-01-31'),
('Women Empowerment Program', 'Skill development, vocational training, and micro-finance support to help women achieve financial independence and dignity.', 600000.00, 180000.00, 'active', '2026-03-01', '2026-12-31'),
('Disaster Relief Fund', 'Emergency relief supplies, temporary shelters, and rehabilitation support for communities affected by floods and natural disasters.', 1200000.00, 90000.00, 'paused', '2026-04-01', '2027-03-31');

-- Sample events
INSERT INTO events (title, description, event_date, event_time, location, max_participants, status) VALUES
('Annual Tree Plantation Drive', 'Join us in planting 5000 saplings across the city to combat climate change and promote a greener environment.', '2026-07-15', '07:00:00', 'Central Park, New Delhi', 200, 'upcoming'),
('Blood Donation Camp', 'A life-saving initiative in partnership with the Red Cross. Every donation can save up to three lives.', '2026-06-25', '09:00:00', 'Community Hall, Mumbai', 150, 'upcoming'),
('Free Education Workshop', 'Career guidance and educational workshop for underprivileged students preparing for competitive exams.', '2026-07-05', '10:00:00', 'UnityCare Center, Bengaluru', 100, 'upcoming'),
('Winter Clothing Distribution', 'Distribution of warm clothes and blankets to homeless and needy families during the winter season.', '2025-12-20', '11:00:00', 'Railway Station Area, Kolkata', 80, 'completed'),
('Health Awareness Seminar', 'Educational seminar on preventive healthcare, nutrition, and hygiene for rural communities.', '2026-08-10', '14:00:00', 'Village Panchayat, Pune', 120, 'upcoming');

-- Sample donations (linked to donors and campaigns)
INSERT INTO donations (donor_id, campaign_id, amount, payment_method, notes) VALUES
(2, 1, 25000.00, 'UPI', 'For education campaign'),
(2, 2, 15000.00, 'Net Banking', 'Clean water support'),
(3, 1, 50000.00, 'Credit Card', 'Annual contribution'),
(3, 4, 20000.00, 'UPI', 'Women empowerment'),
(2, 3, 30000.00, 'Cheque', 'Healthcare camp');

-- Sample event registrations
INSERT INTO event_registrations (event_id, volunteer_id, attendance) VALUES
(1, 4, 'registered'),
(2, 4, 'registered'),
(1, 5, 'registered'),
(4, 5, 'attended');

-- Sample feedback
INSERT INTO feedback (user_id, name, email, category, rating, message) VALUES
(2, 'Rajesh Kumar', 'rajesh@example.com', 'Donation', 5, 'Excellent transparency in how donations are used. Keep up the great work!'),
(4, 'Amit Verma', 'amit@example.com', 'Volunteering', 5, 'Wonderful experience volunteering at the tree plantation drive. Well organized.'),
(NULL, 'Visitor Guest', 'guest@example.com', 'General', 4, 'Very professional and impactful organization. Would love to contribute.');
