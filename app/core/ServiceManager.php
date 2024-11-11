<?php
namespace App\Core;
trait ServiceManager{
    protected $userService='UserService', $friendService='FriendService';
    protected function loadService($service){
        $serviceClass = 'App\\Services\\'.$service;
        if(class_exists($serviceClass)){
            return new $serviceClass();
        }
    }
    public function initializeService(){
        $this->userService = $this->loadService($this->userService);
        $this->friendService = $this->loadService($this->friendService);
    }
    protected function getMyProfile(){
        return $this->userService->getUser($_SESSION['user_id']);
    }
    protected function getMyFriend(){
        return $this->friendService->getFriendList($_SESSION['user_id']);
    }
    protected function getSearchResult(){
        $name = $_SESSION['search_query']??'';  
        return $this->userService->searchUser($name);
    }
    protected function getSearchRecent(){
        $recent = [];
        if(isset($_SESSION['search_recent'])){
            foreach($_SESSION['search_recent'] as $user_id){
                $recent[$user_id] = $this->userService->getUser($user_id);
            }
        }
        return $recent;
    }
    protected function getSearchFav(){
        $fav = [];
        if(isset($_SESSION['search_fav'])){
            foreach($_SESSION['search_fav'] as $user_id){
                $fav[$user_id] = $this->userService->getUser($user_id);
            }
        }
        return $fav;
    }
    protected function getMyQrCode(){
        return $this->userService->getQrCode($_SESSION['user_id'],'svg');
    }
    protected function getShareData(){
        $this->data['my_profile'] = $this->getMyProfile();
        $this->data['my_friend'] = $this->getMyFriend();
        $this->data['search_result'] = $this->getSearchResult();
        $this->data['search_recent'] = $this->getSearchRecent();
        $this->data['search_fav'] = $this->getSearchFav();
        $this->data['my_qrcode'] = $this->getMyQrCode();
    }
}