/**
 * LifeLine Connect - MongoDB Database Initialization & Collection Setup
 * NIBM HDSE 26.1 - Data Management 2 Coursework
 * 
 * Target Database: lifeline_connect
 * Execution: mongosh lifeline_connect 01_collections.js
 */

db = db.getSiblingDB("lifeline_connect");

// 1. Drop existing collections for fresh setup
db.camp_media_awareness.drop();
db.donor_feedback_reviews.drop();
db.emergency_appeals_forum.drop();

// -----------------------------------------------------------------------------
// 2. Collection: camp_media_awareness
// Unstructured campaign promotional materials, guidelines and photos
// -----------------------------------------------------------------------------
db.createCollection("camp_media_awareness", {
    validator: {
        $jsonSchema: {
            bsonType: "object",
            required: ["camp_id", "camp_name", "awareness_materials"],
            properties: {
                camp_id: {
                    bsonType: "int",
                    description: "Relational reference to Oracle camps.camp_id"
                },
                camp_name: {
                    bsonType: "string",
                    description: "Descriptive name of the camp"
                },
                awareness_materials: {
                    bsonType: "array",
                    description: "List of flexible media objects (flyers, banners, pdfs)"
                },
                social_tags: {
                    bsonType: "array",
                    description: "Array of hashtag strings"
                }
            }
        }
    }
});

// Index on camp_id for quick lookups
db.camp_media_awareness.createIndex({ "camp_id": 1 });

// -----------------------------------------------------------------------------
// 3. Collection: donor_feedback_reviews
// Donor ratings (1-5 stars) and qualitative feedback for completed camps
// -----------------------------------------------------------------------------
db.createCollection("donor_feedback_reviews", {
    validator: {
        $jsonSchema: {
            bsonType: "object",
            required: ["camp_id", "donor_name", "rating", "feedback_text"],
            properties: {
                camp_id: { bsonType: "int" },
                venue_name: { bsonType: "string" },
                donor_id: { bsonType: "int" },
                donor_name: { bsonType: "string" },
                rating: {
                    bsonType: "int",
                    minimum: 1,
                    maximum: 5,
                    description: "Rating from 1 to 5 stars"
                },
                feedback_text: { bsonType: "string" },
                review_date: { bsonType: "date" }
            }
        }
    }
});

// Indexes for aggregation and camp lookup
db.donor_feedback_reviews.createIndex({ "camp_id": 1, "rating": -1 });

// -----------------------------------------------------------------------------
// 4. Collection: emergency_appeals_forum
// Urgent broadcast appeals, community discussion threads, and Q&A
// -----------------------------------------------------------------------------
db.createCollection("emergency_appeals_forum", {
    validator: {
        $jsonSchema: {
            bsonType: "object",
            required: ["type", "required_blood_group", "title", "status"],
            properties: {
                type: { enum: ["EMERGENCY_APPEAL", "GENERAL_DISCUSSION", "QA_POST"] },
                required_blood_group: { bsonType: "string" },
                title: { bsonType: "string" },
                description: { bsonType: "string" },
                status: { enum: ["OPEN", "RESOLVED", "CLOSED"] }
            }
        }
    }
});

// Text Search Index for keyword and blood group queries (PDF Requirement)
db.emergency_appeals_forum.createIndex({
    title: "text",
    description: "text",
    required_blood_group: "text"
});

print("MongoDB Collections and Indexes initialized successfully for lifeline_connect database.");

