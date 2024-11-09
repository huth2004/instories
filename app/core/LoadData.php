<?php
namespace App\Core;
trait LoadData{
    protected $userService='UserService', $friendService='FriendService', $postService='PostService';
    protected function loadMyProfile(){
        $this->data['my_profile'] = $this->userService->getUser($_SESSION['user_id']);
    }
    protected function loadMyFriend(){
        $this->data['my_friend'] = $this->friendService->getFriendList($_SESSION['user_id']);
    }
    protected function loadSearchResult(){
        $name = $_SESSION['search_query']??'';  
        $this->data['search_result'] = $this->userService->searchUser($name);
    }
    protected function loadSearchRecent(){
        $recent = [];
        if(isset($_SESSION['search_recent'])){
            foreach($_SESSION['search_recent'] as $user_id){
                $recent[$user_id] = $this->userService->getUser($user_id);
            }
        }
        $this->data['search_recent'] = $recent;
    }
    protected function loadSearchFav(){
        $fav = [];
        if(isset($_SESSION['search_fav'])){
            foreach($_SESSION['search_fav'] as $user_id){
                $fav[$user_id] = $this->userService->getUser($user_id);
            }
        }
        $this->data['search_fav'] = $fav;
    }
    protected function loadAllData(){
        $this->userService = $this->loadService($this->userService);
        $this->friendService = $this->loadService($this->friendService);
        $this->postService = $this->loadService($this->postService);
        $this->loadSearchResult();
        $this->loadSearchRecent();
        $this->loadSearchFav();
        $this->loadMyProfile();
        $this->loadMyFriend();
    }
}