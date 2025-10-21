<?php

namespace App\Http\Controllers\API;

use App\Models\Task;
use App\Models\Countrie;
use Illuminate\Http\Request;
use App\Models\SocialMediaService;
use Tymon\JWTAuth\Facades\JWTAuth;
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Validator;

class TaskController extends Controller
{
    public function createTask(Request $request){
            try {
            // Validate input data
            $validator = Validator::make($request->all(), [
                'sm_id'       => 'required|integer|exists:social_media,id',
                'country_id'  => 'required|integer|exists:countries,id',
                'sms_id'      => 'required|integer|exists:social_media_services,id',
                'quantity'    => 'required|integer|min:'.$request->min_quantity,
                'description' => 'required|string',
                'link'        => 'required|url',
                'price'       => 'required|numeric',
                'min_quantity'=> 'required|numeric|min:1',
            ]);

            // Return validation errors if any
            if ($validator->fails()) {
                return response()->json([
                    'status'  => false,
                    'message' => 'Validation failed.',
                    'errors'  => $validator->errors(),
                ], 422);
            }

            $sms=SocialMediaService::findOrFail($request->sms_id)->first();
            $country=Countrie::findOrFail($request->country_id)->first();
            
            $totalprice=$sms->unit_price*$request->quantity;
            $performerAmount=$totalprice/2;
            $perperfrom=$performerAmount/ $request->quantity / $country->token_rate;
            $totaltoken=$performerAmount/$country->token_rate;

            return response()->json([
                'quantity'=>$request->quantity,
                'unit_price'=>$sms->unit_price,
                'total_price'=>$totalprice,
                'performer_amount'=>$performerAmount,
                'per_perform_token'=>$perperfrom,
                'total_token'=>$totaltoken
            ]);




            $user=JWTAuth::user();







            // Create the task
            $task = Task::create([
                'sm_id'             => $request->sm_id,
                'sms_id'            => $request->sms_id,
                'user_id'           => $user->id,
                'country_id'        => $request->country_id,
                'quantity'          => $request->quantity,
                'description'       => $request->description,
                'link'              => $request->link,
                'per_perform'       => $perperfrom,
                'total_token'       => $totaltoken,
                'unite_price'       => $sms->unit_price,
                'total_price'       => $totalprice,
            ]);

            return response()->json([
                'status'  => true,
                'message' => 'Task created successfully.',
                'data'    => $task,
            ], 201);

        } catch (QueryException $e) {
            return response()->json([
                'status'  => false,
                'message' => 'Database error while creating task.',
                'error'   => $e->getMessage(),
            ], 500);
        } catch (Exception $e) {
            return response()->json([
                'status'  => false,
                'message' => 'Something went wrong.',
                'error'   => $e->getMessage(),
            ], 500);
        }
    }

    public function allTask()
    {
        try {
            $tasks = Task::with([
                'country:id,name,flag',
                'social:id,name,icon_url',
                'engagement:id,engagement_name',
                'creator:id,name,avatar'
            ])->where('status','pending')->orderBy('created_at', 'desc')->paginate(10,[
                'id',
                'sm_id','country_id','sms_id','user_id',
                'quantity',
                'description',
                'link',
                'per_perform',
                'status',
                'created_at'
            ]);

            return response()->json([
                'status'  => true,
                'message' => 'All tasks fetched successfully.',
                'data'    => $tasks
            ], 200);

        } catch (\Exception $e) {
            return response()->json([
                'status'  => false,
                'message' => 'Failed to fetch tasks.',
                'error'   => $e->getMessage()
            ], 500);
        }
    }

    public function myTask()
    {
        try {
            $tasks = Task::with([
                'country:id,name,flag,currency_code',
                'social:id,name,icon_url',
                'engagement:id,engagement_name',
                'creator:id,name,avatar'
            ])->where('status','pending')->orderBy('created_at', 'desc')->paginate(10,[
                'id',
                'sm_id','country_id','sms_id','user_id',
                'quantity',
                'description',
                'link',
                'performed',
                'per_perform',
                'token_distributed',
                'total_price',
                'status',
                'created_at'
            ]);

            return response()->json([
                'status'  => true,
                'message' => 'All tasks fetched successfully.',
                'data'    => $tasks
            ], 200);

        } catch (\Exception $e) {
            return response()->json([
                'status'  => false,
                'message' => 'Failed to fetch tasks.',
                'error'   => $e->getMessage()
            ], 500);
        }
    }

}
