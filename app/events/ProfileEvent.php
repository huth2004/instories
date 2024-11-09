<?php
namespace App\Events;
use App\Core\Event;
use App\Core\Request;
use App\Services\FriendService;
class ProfileEvent extends Event {
    private $friendService;
    private $user_id;
    private $friend_id;
    private $status_init;

    public function __construct() {
        parent::__construct();
        
        $request = new Request();
        $user_id = $request->getValue('user_id');
        $friend_id = $request->getValue('friend_id');

        $this->friendService = new FriendService();
        $this->user_id = $user_id;
        $this->friend_id = $friend_id;
        $this->status_init = $this->friendService->getStatus($this->user_id, $this->friend_id);
    }

    public function handle() {
        $status = $this->friendService->getStatus($this->user_id, $this->friend_id);
        if ($status != $this->status_init) {
            $this->status_init = $status;
            echo "data: " . json_encode($status) . "\n\n";
            ob_flush();
            flush();
        }
    }
}