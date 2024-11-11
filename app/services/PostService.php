<?php
namespace App\Services;
use App\App;
use App\Core\Service;
use App\Core\Request;
use App\Models\PostModel;
use App\Models\LikeModel;
use App\Models\CommentModel;
use App\Models\ShareModel;
use App\Services\FriendService;
class PostService extends Service
{
    private $postModel, $likeModel, $commentModel, $shareModel;
    private $friendService;
    function __construct()
    {
        $this->postModel = new PostModel();
        $this->likeModel = new LikeModel();
        $this->commentModel = new CommentModel();
        $this->shareModel = new ShareModel();
        $this->friendService = new FriendService();
    }
    public function upload($user_id)
    {
        $request = new Request();
        if (!$request->isPost()) {
            redirect($_SERVER['HTTP_REFERER']??'/');
        }

        // Kiểm tra CSRF Token
        $token = session_get_once('token');
        if ($token != $request->getValue('token')) {
            App::$app->loadError("405", [
                "message" => "Form không được xác thực !"
            ]);
            die();
        }

        $data = $request->getData();

        if(empty($data['post_text']) && empty($data['post_image']['tmp_name']) && empty($data['post_video']['tmp_name'])){
            redirect($_SERVER['HTTP_REFERER']??'/');
        }

        if (!empty($data['post_image']['tmp_name'])) {
            $media_type = 'image';
            $media_url = $this->uploadFile($data['post_image'], 'posts/images');
        } elseif (!empty($data['post_video']['tmp_name'])) {
            $media_type = 'video';
            $media_url = $this->uploadFile($data['post_video'], 'posts/videos');
        } else {
            $media_type = 'none';
            $media_url = null;
        }

        $post = [
            'user_id' => $user_id,
            'content' => $data['post_text'],
            'privacy' => $data['post_privacy'],
            'media_type' => $media_type,
            'media_url' => $media_url,
        ];

        $this->postModel->addPost($post);

        redirect($_SERVER['HTTP_REFERER']??'/');
    }

    public function getFriendPost($user_id)
    {
        $friends = $this->friendService->getFriendList($user_id);
        $posts = [];
        foreach ($friends as $friend) {
            $posts = array_merge($posts, $this->getPosts($user_id, $friend['user_id']));
        }
        return $posts;
    }

    public function getFriendShare($user_id)
    {
        $friends = $this->friendService->getFriendList($user_id);
        $shares = [];
        foreach ($friends as $friend) {
            $shares = array_merge($shares, $this->getShares($user_id, $friend['user_id']));
        }
        return $shares;
    }

    public function scorePost($post)
    {
        $like_weight = 1.0;
        $comment_weight = 2.0;
        $share_weight = 3.0;
        $view_weight = 0.5;
        $time_weight = 0.25;

        // Tính tổng tương tác
        $interactionScore = (
            count($post['like']) * $like_weight +
            count($post['comment']) * $comment_weight +
            count($post['share']) * $share_weight +
            $post['views'] * $view_weight
        );

        // Tính điểm thời gian (càng mới càng cao)
        $timeDifference = time() - strtotime($post['created_at']);
        $timeScore = 1 / ($timeDifference + 1) * $time_weight;

        // Xếp hạng tổng
        $score = $interactionScore + $timeScore;

        return $score;
    }

    public function getFeed($user_id, $option, $post_recent = [])
    {
        $posts = [];
        $shares = [];
        switch ($option['proposal']) {
            case 'all':
                $posts = array_merge(
                    $posts,
                    $this->postModel->getPublicPost(),
                    $this->getFriendPost($user_id),
                    $this->getPosts($user_id, $user_id)
                );
                $shares = array_merge(
                    $shares,
                    $this->shareModel->getPublicShare(),
                    $this->getFriendShare($user_id),
                    $this->getShares($user_id, $user_id)
                );
                break;
            case 'friend':
                $posts = $this->getFriendPost($user_id);
                $shares = $this->getFriendShare($user_id);
                break;
            case 'self':
                $posts = $this->getPosts($user_id, $user_id);
                $shares = $this->getShares($user_id, $user_id);
                break;
            default:
                break;
        }

        $uniquePosts = [];
        foreach ($posts as $item) {
            if (!in_array($item, $uniquePosts, true)) {
                $uniquePosts[$item['post_id']] = $this->getInterraction($item);
            }
        }
        $posts = $uniquePosts;

        $uniqueShares = [];
        foreach ($shares as $item) {
            if (!in_array($item, $uniqueShares, true)) {
                $post = $this->postModel->getPost($item['post_id']);
                $item['post'] = $this->getInterraction($post);
                $uniqueShares[$item['share_id']] = $item;
            }
        }
        $shares = $uniqueShares;

        $posts = array_merge($posts, $shares);

        switch ($option['type']) {
            case 'image':
                $posts = array_filter($posts, function ($post) {
                    if (isset($post['media_type'])) {
                        return $post['media_type'] == 'image';
                    } else {
                        return $post['post']['media_type'] == 'image';
                    }
                });
                break;
            case 'video':
                $posts = array_filter($posts, function ($post) {
                    if (isset($post['media_type'])) {
                        return $post['media_type'] == 'video';
                    } else {
                        return $post['post']['media_type'] == 'video';
                    }
                });
                break;
            default:
                break;
        }

        switch ($option['category']) {
            case 'newest':
                usort($posts, function ($a, $b) {
                    return strtotime($b['created_at']) - strtotime($a['created_at']);
                });
                break;
            case 'trend':
                usort($posts, function ($a, $b) {
                    $a = $a['post'] ?? $a;
                    $b = $b['post'] ?? $b;
                    return $this->scorePost($b) - $this->scorePost($a);
                });
                break;
            case 'recent':
                $recentPosts = [];
                foreach($post_recent as $post_id){
                    foreach($posts as $key => $post){
                        if($post['post_id'] == $post_id){
                            $recentPosts[] = $post;
                            unset($posts[$key]);
                        }
                    }
                }
                $posts = $recentPosts;
                break;
        }
        return $posts;
    }
    public function getPost($user_id, $post_id)
    {
        $post = $this->postModel->getPost($post_id);
        $visible = $this->visiblePost($user_id, $post);
        if ($visible) {
            $post = $this->getInterraction($post);
            return $post;
        }
        return null;
    }

    public function getPosts($user_id, $friend_id)
    {
        $posts = $this->postModel->getPosts($friend_id);
        $posts = $this->visiblePosts($user_id, $posts);
        return $posts;
    }
    public function likePost($user_id)
    {
        $request = new Request();
        if ($request->isAjax()) {
            // Kiểm tra CSRF Token
            $token = $_SESSION['token'];
            if ($token != $request->getValue('token')) {
                App::$app->loadError("405", [
                    "message" => "Form không được xác thực !"
                ]);
                die();
            }

            header('Content-Type: application/json');
            $post_id = $request->getValue('post_id');
            $liked = $this->likeModel->hasLiked($user_id, $post_id);
            if ($liked) {
                $status = $this->likeModel->removeLike($user_id, $post_id);
                if ($status) {
                    echo json_encode(['success' => true, 'liked' => false]);
                    return $post_id;
                }
            } else {
                $status = $this->likeModel->addLike($user_id, $post_id);
                if ($status) {
                    echo json_encode(['success' => true, 'liked' => true]);
                    return $post_id;
                }
            }
            echo json_encode(['success' => false]);
            return null;
        }
    }
    public function commentPost($user_id)
    {
        $request = new Request();
        if ($request->isAjax()) {
            // Kiểm tra CSRF Token
            $token = $_SESSION['token'];
            if ($token != $request->getValue('token')) {
                App::$app->loadError("405", [
                    "message" => "Form không được xác thực !"
                ]);
                die();
            }
            header('Content-Type: application/json');
            $post_id = $request->getValue('post_id');
            $content = $request->getValue('content');

            $post = $this->postModel->getPost($post_id);
            $visible = $this->visiblePost($user_id, $post);
            if ($visible && !empty($content)) {
                $status = $this->commentModel->addComment($user_id, $post_id, $content);
                if ($status) {
                    echo json_encode(['success' => true]);
                    return $post_id;
                }
            }
            echo json_encode(['success' => false]);
            return null;
        }
    }
    public function editComment($user_id)
    {
        $request = new Request();
        if ($request->isAjax()) {
            // Kiểm tra CSRF Token
            $token = $_SESSION['token'];
            if ($token != $request->getValue('token')) {
                App::$app->loadError("405", [
                    "message" => "Form không được xác thực !"
                ]);
                die();
            }

            header('Content-Type: application/json');
            $comment_id = $request->getValue('comment_id');
            $content = $request->getValue('content');
            $comment = $this->commentModel->getComment($comment_id);
            $post = $this->postModel->getPost($comment['post_id']);
            $visible = $this->visiblePost($user_id, $post);
            if ($visible && !empty($content)) {
                $status = $this->commentModel->updateComment($comment_id, $content);
                if ($status) {
                    echo json_encode(['success' => true]);
                    return $comment['post_id'];
                }
            }
            echo json_encode(['success' => false]);
            return null;
        }
    }

    public function removeComment($user_id)
    {
        $request = new Request();
        if ($request->isAjax()) {
            // Kiểm tra CSRF Token
            $token = $_SESSION['token'];
            if ($token != $request->getValue('token')) {
                App::$app->loadError("405", [
                    "message" => "Form không được xác thực !"
                ]);
                die();
            }

            header('Content-Type: application/json');
            $comment_id = $request->getValue('comment_id');
            $comment = $this->commentModel->getComment($comment_id);
            $post = $this->postModel->getPost($comment['post_id']);
            $visible = $this->visiblePost($user_id, $post);
            if ($visible) {
                $status = $this->commentModel->removeComment($comment_id);
                if ($status) {
                    echo json_encode(['success' => true]);
                    return $comment['post_id'];
                }
            }
            echo json_encode(['success' => false]);
            return null;
        }
    }

    public function getProfilePost($user_id, $profile_id, $type = 'all')
    {
        $posts = $this->getPosts($user_id, $profile_id);
        $posts = $this->getInteractions($posts);
        $shares = $this->getShares($user_id, $profile_id);
        foreach ($shares as $share) {
            $post = $this->postModel->getPost($share['post_id']);
            $post = $this->getInterraction($post);
            $share['post'] = $post;
            $shares[] = $share;
        }

        $uniquePosts = [];
        foreach ($posts as $item) {
            if (!in_array($item, $uniquePosts, true)) {
                $uniquePosts[$item['post_id']] = $item;
            }
        }
        $posts = $uniquePosts;

        $uniqueShares = [];
        foreach ($shares as $item) {
            if (!in_array($item, $uniqueShares, true)) {
                $uniqueShares[$item['share_id']] = $item;
            }
        }
        $shares = $uniqueShares;
        
        if ($type == 'image') {
            $posts = array_filter($posts, function ($post) {
                return $post['media_type'] == 'image';
            });
            $shares = array_filter($shares, function ($share) {
                return $share['post']['media_type'] == 'image';
            });
        } else if ($type == 'video') {
            $posts = array_filter($posts, function ($post) {
                return $post['media_type'] == 'video';
            });
            $shares = array_filter($shares, function ($share) {
                return $share['post']['media_type'] == 'video';
            });
        }

        $posts = array_merge($posts, $shares);
       
        usort($posts, function ($a, $b) {
            return strtotime($b['created_at']) - strtotime($a['created_at']);
        });
        return $posts;
    }

    public function sharePost($user_id)
    {
        $request = new Request();
        if ($request->isPost()) {

            // Kiểm tra CSRF Token
            $token = $_SESSION['token'];
            if ($token != $request->getValue('token')) {
                App::$app->loadError("405", [
                    "message" => "Form không được xác thực !"
                ]);
                die();
            }

            $post_id = $request->getValue('post_id');
            $privacy = $request->getValue('privacy');
            $post = $this->postModel->getPost($post_id);
            $visible = $this->visiblePost($user_id, $post);
            $shared = $this->shareModel->hasShared($user_id, $post_id);
            if ($visible && !$shared) {
                $this->shareModel->addShare($user_id, $post_id, $privacy);
            }
        }
        redirect($_SERVER['HTTP_REFERER']??'/');
    }
    public function viewPost($user_id, $post_recent)
    {
        $request = new Request();
        if ($request->isAjax()) {
            // Kiểm tra CSRF Token
            // $token = $_SESSION['token'];
            // if ($token != $request->getValue('token')) {
            //     App::$app->loadError("405", [
            //         "message" => "Form không được xác thực !"
            //     ]);
            //     die();
            // }

            header('Content-Type: application/json');
            $post_id = $request->getValue('post_id');
            $post = $this->postModel->getPost($post_id);

            $visible = $this->visiblePost($user_id, $post);

            if ($post['user_id'] != $user_id && $visible && !in_array($post_id, $post_recent)) {
                $status = $this->postModel->increaseView($post_id);
                if ($status) {
                    echo json_encode(['success' => true]);
                    return $post_id;
                }
            }
            echo json_encode(['success' => false]);
            return null;
        }
    }
    public function visibleShare($user_id, $share)
    {
        $status = $this->friendService->getStatus($user_id, $share['user_id']);
        $post = $this->postModel->getPost($share['post_id']);
        $visible = $this->visiblePost($user_id, $post);
        if (($status == 'self' || $share['privacy'] == 'public' || ($status == 'accepted' && $share['privacy'] == 'friends')) && $visible) {
            return true;
        }
        return false;
    }
    public function visibleShares($user_id, $shares = [])
    {
        $visibleShares = [];
        foreach ($shares as $share) {
            if ($this->visibleShare($user_id, $share)) {
                $post = $this->getPost($user_id, $share['post_id']);
                $post = $this->getInterraction($post);
                $share['post'] = $post;
                $visibleShares[] = $share;
            }
        }
        return $visibleShares;
    }

    public function visiblePost($user_id, $post)
    {
        $status = $this->friendService->getStatus($user_id, $post['user_id']);
        if ($status == 'self' || $post['privacy'] == 'public' || ($status == 'accepted' && $post['privacy'] == 'friends')) {
            return true;
        }
        return false;
    }
    public function visiblePosts($user_id, $posts = [])
    {
        $visiblePosts = [];
        foreach ($posts as $post) {
            if ($this->visiblePost($user_id, $post)) {
                $visiblePosts[] = $post;
            }
        }
        return $visiblePosts;
    }
    public function getInterraction($post)
    {
        $likes = $this->likeModel->getLikeForPost($post['post_id']);
        $comments = $this->commentModel->getCommentForPost($post['post_id']);
        $shares = $this->shareModel->getShareForPost($post['post_id']);

        $post['like'] = [];
        foreach ($likes as $like) {
            $post['like'][$like['user_id']] = $like;
        }

        $post['comment'] = [];
        foreach ($comments as $comment) {
            $post['comment'][$comment['comment_id']] = $comment;
        }

        $post['share'] = [];
        foreach ($shares as $share) {
            $post['share'][$share['user_id']] = $share;
        }

        return $post;
    }
    public function getInteractions($posts)
    {
        $interactions = [];
        foreach ($posts as $post) {
            $interactions[$post['post_id']] = $this->getInterraction($post);
        }
        return $interactions;
    }

    public function getShares($user_id, $friend_id)
    {
        $shares = $this->shareModel->getShares($friend_id);
        $shares = $this->visibleShares($user_id, $shares);
        return $shares;
    }

    public function getLikes($user_id)
    {
        $likes = $this->likeModel->getLikeByUser($user_id);
        $likes = $this->visiblePosts($user_id, $likes);
        $likes = $this->getInteractions($likes);
        return $likes;
    }
}