/**
 * LifeLine Connect - MongoDB Sample Seed Data & Coursework Queries
 * NIBM HDSE 26.1 - Data Management 2 Coursework
 * 
 * Target Database: lifeline_connect
 * Execution: mongosh lifeline_connect 02_seed_data.js
 */

db = db.getSiblingDB("lifeline_connect");

// -----------------------------------------------------------------------------
// 1. Seed camp_media_awareness
// -----------------------------------------------------------------------------
db.camp_media_awareness.insertMany([
    {
        camp_id: NumberInt(1),
        camp_name: "Colombo Mega Blood Drive 2026",
        awareness_materials: [
            {
                type: "guideline_pdf",
                title: "Pre-Donation Medical Preparation Guidelines",
                file_url: "uploads/guidelines/pre_donation_rules.pdf",
                format: "PDF",
                file_size_kb: 450
            },
            {
                type: "promotional_banner",
                title: "Official Colombo Drive Social Banner",
                image_url: "uploads/media/colombo_drive_banner.jpg",
                dimensions: "1920x1080",
                format: "JPG"
            }
        ],
        social_tags: ["#GiveBloodSaveLives", "#ColomboDonation", "#LifeLineConnect", "#NIBM"],
        created_at: new Date("2026-08-01T09:00:00Z")
    },
    {
        camp_id: NumberInt(2),
        camp_name: "Kandy Poya Day Donation Campaign",
        awareness_materials: [
            {
                type: "promotional_video",
                title: "Poya Day Motivation Short",
                video_url: "uploads/media/kandy_poya_video.mp4",
                duration_sec: 45
            }
        ],
        social_tags: ["#KandyBloodDrive", "#PoyaDonation", "#LifeLineSriLanka"],
        created_at: new Date("2026-08-10T10:30:00Z")
    }
]);

// -----------------------------------------------------------------------------
// 2. Seed donor_feedback_reviews
// -----------------------------------------------------------------------------
db.donor_feedback_reviews.insertMany([
    {
        camp_id: NumberInt(1),
        venue_name: "BMICH Exhibition Hall A",
        donor_id: NumberInt(1),
        donor_name: "Kasun Perera",
        rating: NumberInt(5),
        feedback_text: "Very well organized! The nurses were gentle, the air-conditioned hall was comfortable, and snacks were great.",
        review_date: new Date("2026-08-15T15:30:00Z"),
        verified_donor: true
    },
    {
        camp_id: NumberInt(1),
        venue_name: "BMICH Exhibition Hall A",
        donor_id: NumberInt(2),
        donor_name: "Naveen Fernando",
        rating: NumberInt(5),
        feedback_text: "Clean environment and zero queue waiting time thanks to digital registration. Kudos to LifeLine Connect!",
        review_date: new Date("2026-08-15T16:15:00Z"),
        verified_donor: true
    },
    {
        camp_id: NumberInt(2),
        venue_name: "Kandy City Centre Auditorium",
        donor_id: NumberInt(3),
        donor_name: "Dilani Jayasinghe",
        rating: NumberInt(4),
        feedback_text: "Good experience overall, but could have had more beds to reduce the 15-minute wait.",
        review_date: new Date("2026-08-28T14:00:00Z"),
        verified_donor: true
    },
    {
        camp_id: NumberInt(2),
        venue_name: "Kandy City Centre Auditorium",
        donor_id: NumberInt(5),
        donor_name: "Ishara Gunasekara",
        rating: NumberInt(5),
        feedback_text: "Doctor explained every step patiently. Received an automated SMS thanking me right after!",
        review_date: new Date("2026-08-28T14:45:00Z"),
        verified_donor: true
    }
]);

// -----------------------------------------------------------------------------
// 3. Seed emergency_appeals_forum
// -----------------------------------------------------------------------------
db.emergency_appeals_forum.insertMany([
    {
        type: "EMERGENCY_APPEAL",
        required_blood_group: "O-",
        hospital_name: "National Hospital of Sri Lanka",
        urgency: "CRITICAL",
        title: "Urgent Need for O Negative Blood for Emergency Surgery",
        description: "Patient undergoing critical cardiac bypass surgery at NHSL Colombo requires 3 units immediately.",
        contact_number: "+94112691111",
        status: "OPEN",
        posted_date: new Date("2026-09-07T08:00:00Z"),
        discussion_threads: [
            {
                comment_id: NumberInt(1),
                author_name: "Dr. Nimal Silva",
                author_role: "Blood Bank Officer",
                message: "1 unit dispatched from Kalubowila. Still require 2 voluntary O- donors.",
                timestamp: new Date("2026-09-07T08:45:00Z")
            },
            {
                comment_id: NumberInt(2),
                author_name: "Chamara Silva",
                author_role: "Voluntary Donor",
                message: "I am O- and eligible. Heading to NHSL Blood Bank right now.",
                timestamp: new Date("2026-09-07T09:10:00Z")
            }
        ]
    },
    {
        type: "EMERGENCY_APPEAL",
        required_blood_group: "B+",
        hospital_name: "Teaching Hospital Karapitiya",
        urgency: "URGENT",
        title: "Emergency Platelet & Whole Blood Need for Dengue Patient",
        description: "Urgent requirement for B positive blood units for critical dengue hemorrhagic fever patient.",
        contact_number: "+94912232250",
        status: "OPEN",
        posted_date: new Date("2026-09-07T11:00:00Z"),
        discussion_threads: []
    }
]);

print("Sample documents inserted successfully.");

// =============================================================================
// DEMONSTRATION OF REQUIRED MONGODB QUERIES (Coursework Rubric 15% Marks)
// =============================================================================

print("\n--- QUERY 1: Retrieve all feedback and reviews for Camp ID 1 ---");
const q1 = db.donor_feedback_reviews.find({ camp_id: NumberInt(1) }).toArray();
printjson(q1);

print("\n--- QUERY 2: Top-rated donation camps using Aggregation Pipeline ---");
const q2 = db.donor_feedback_reviews.aggregate([
    {
        $group: {
            _id: "$camp_id",
            venue_name: { $first: "$venue_name" },
            average_rating: { $avg: "$rating" },
            total_reviews: { $sum: 1 }
        }
    },
    { $sort: { average_rating: -1 } }
]).toArray();
printjson(q2);

print("\n--- QUERY 3: Search emergency appeals using Text Search Index ---");
const q3 = db.emergency_appeals_forum.find({
    $text: { $search: "cardiac surgery O-" }
}).toArray();
printjson(q3);

