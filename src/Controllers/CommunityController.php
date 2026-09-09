<?php
namespace App\Controllers;

use App\Database\MongoConnection;
use App\Helpers\View;
use App\Helpers\Session;

class CommunityController {
    public function index(): void {
        $status = [
            'connected'        => false,
            'server_info'      => 'Service Standby',
            'user_friendly_msg'=> 'Community engagement channel is initializing.'
        ];

        try {
            $mongoConn = MongoConnection::getInstance();
            $status = $mongoConn->getStatus();

            if ($_SERVER['REQUEST_METHOD'] === 'POST' && $status['connected']) {
                $action = $_POST['action'] ?? '';
                if ($action === 'post_appeal') {
                    $appealsColl = $mongoConn->getCollection('emergency_appeals_forum');
                    if ($appealsColl) {
                        $document = [
                            'title' => $_POST['title'] ?? '',
                            'description' => $_POST['description'] ?? '',
                            'required_blood_group' => $_POST['required_blood_group'] ?? '',
                            'urgency' => $_POST['urgency'] ?? 'HIGH',
                            'contact_number' => $_POST['contact_number'] ?? '',
                            'posted_date' => new \MongoDB\BSON\UTCDateTime(),
                            'discussion_threads' => []
                        ];
                        $appealsColl->insertOne($document);
                        Session::setToast('success', 'Appeal Posted', 'Your emergency appeal has been broadcasted to the community.');
                        header('Location: index.php?route=community');
                        exit;
                    }
                } elseif ($action === 'submit_review') {
                    $reviewsColl = $mongoConn->getCollection('donor_feedback_reviews');
                    if ($reviewsColl) {
                        $document = [
                            'camp_id' => (int)($_POST['camp_id'] ?? 0),
                            'venue_name' => $_POST['venue_name'] ?? '',
                            'rating' => (int)($_POST['rating'] ?? 5),
                            'review_text' => $_POST['review_text'] ?? '',
                            'date' => new \MongoDB\BSON\UTCDateTime()
                        ];
                        $reviewsColl->insertOne($document);
                        Session::setToast('success', 'Review Submitted', 'Thank you for your valuable feedback!');
                        header('Location: index.php?route=community');
                        exit;
                    }
                }
            }
        } catch (\Throwable $e) {
            if ($_SERVER['REQUEST_METHOD'] === 'POST') {
                Session::setToast('danger', 'Error', 'Failed to process your request.');
                header('Location: index.php?route=community');
                exit;
            }
        }

        View::render('community.index', [
            'title'         => 'Community Appeals & Feedback - LifeLine Connect',
            'mongoStatus'   => $status
        ]);
    }
}
