<?php
namespace App\Controllers;

use App\Database\MongoConnection;
use App\Helpers\View;

class CommunityController {
    public function index(): void {
        $appeals = [];
        $topRatedCamps = [];
        $status = [
            'connected'        => false,
            'server_info'      => 'Service Standby',
            'user_friendly_msg'=> 'Community engagement channel is initializing.'
        ];

        try {
            $mongoConn = MongoConnection::getInstance();
            $status = $mongoConn->getStatus();

            // ONLY fetch real data if database connection is TRUE
            if ($status['connected']) {
                $appealsColl = $mongoConn->getCollection('emergency_appeals_forum');
                if ($appealsColl) {
                    $cursor = $appealsColl->find([], ['sort' => ['posted_date' => -1], 'limit' => 10]);
                    $appeals = iterator_to_array($cursor);
                }

                $reviewsColl = $mongoConn->getCollection('donor_feedback_reviews');
                if ($reviewsColl) {
                    // Real MongoDB Aggregation Pipeline
                    $pipeline = [
                        [
                            '$group' => [
                                '_id'            => '$camp_id',
                                'venue_name'     => ['$first' => '$venue_name'],
                                'average_rating' => ['$avg' => '$rating'],
                                'total_reviews'  => ['$sum' => 1]
                            ]
                        ],
                        ['$sort' => ['average_rating' => -1]],
                        ['$limit' => 5]
                    ];
                    $aggCursor = $reviewsColl->aggregate($pipeline);
                    $topRatedCamps = iterator_to_array($aggCursor);
                }
            }
        } catch (\Throwable $e) {
            $appeals = [];
            $topRatedCamps = [];
        }

        View::render('community.index', [
            'title'         => 'Community Appeals & Feedback - LifeLine Connect',
            'mongoStatus'   => $status,
            'appeals'       => $appeals,
            'topRatedCamps' => $topRatedCamps
        ]);
    }
}
