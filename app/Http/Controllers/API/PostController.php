<?php

namespace App\Http\Controllers\API;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\PostModel;
use App\Models\User;
use Illuminate\Support\Facades\Gate;
use Illuminate\Foundation\Auth\Access\AuthorizesRequests;
use App\Jobs\SendOrderEmail;
use App\Services\CalculateTotalService;
use App\Contracts\PaymentInterface;

class PostController extends Controller
{
    use AuthorizesRequests;

    public function __construct(
        private CalculateTotalService $calculateTotalService,
        private PaymentInterface $paymentService
    ) {}

    function create(Request $request){
        $post = PostModel::create([
            'title' => $request->title,
            'description' => $request->description,
            'user_id' => $request->user_id
        ]);
        return response()->json($post, 200);
    }

    function getAllPosts(){
        $posts = PostModel::all();
        return response()->json($posts, 200);
    }

    function getPostById($id){
        $post = PostModel::find($id);
        return response()->json($post, 200);
    }

    function getPostByUserId($id){
        $post = PostModel::whereHas('user', function($query) use ($id){
            $query->where('id', $id);
        })->get();
        return response()->json($post, 200);
    }

    function getUserByPostId(PostModel $post){
        $this->authorize('update', $post);
        
        SendOrderEmail::dispatch($post->id);
        
        // if (!Gate::allows('access-dashboard')) return response()->json(['message' => 'Unauthorized'], 403);
        
        $userPost = User::with('posts')->find($post->user?->id);
        $userName = User::find($post->user?->id)->name;
        $total = $this->calculateTotalService->calculateTotal(1000, 18);
        $result = $this->paymentService->pay(1000);
        // $userPost = User::where('id', $id)->first()->posts->where('user_id', 1);
        return response()->json([$userPost, $userName, $total, $result], 200);
    }
}
