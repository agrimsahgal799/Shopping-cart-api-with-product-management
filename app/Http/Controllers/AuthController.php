<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\User;
use Illuminate\Support\Facades\Hash;
use Illuminate\Http\Response;

class AuthController extends Controller
{
    public function __construct()
    {
        $this->middleware(function ($request, $next) {
            $request->headers->set('Accept', 'application/json');

            return $next($request);
        });
    }
    
    public function index(){
        $this->login();
    }

    public function login(Request $request){
        if($request->has('email') && $request->filled('email')){
            if($request->has('password') && $request->filled('password')){
				
                $data = $request->all();
                // echo '<pre>';print_r($data);die();
				
                $email = $request['email'];
                $password = $request['password'];

                $user_data = User::where(['email'=>$email])->get()->first();
                
                if(!is_null($user_data) && Hash::check($password, $user_data->password))
                {   
                    // echo "Login successfully";
                    // die();
                    return response()->json([
                        'error'=>false,
                        'message'=>'Login successfully.',
                        'user'=>[
                            'id'=>$user_data->id,
                            'name'=>$user_data->name,
                            'email'=>$user_data->email
                        ]
                    ]);
                }
                else{
                    return response()->json(['error'=>true,'message'=>'Invalid login credentials.']);
                }
            }
			else{
				return response()->json(['error'=>true,'message'=>'Invalid login credentials.']);
			}
        }
		else{
			return response()->json(['error'=>true,'message'=>'Invalid login credentials.']);
		}
    }

    public function register(Request $request)
    {
        if($request->has('name') && $request->filled('name'))
        {
            if($request->has('email') && $request->filled('email'))
            {
                if(filter_var($request->email, FILTER_VALIDATE_EMAIL))
                {
                    if($request->has('password') && $request->filled('password'))
                    {   
                        
                        $post = $request->all();
                        // echo '<pre>';
                        // print_r($post);
                        // echo '</pre>';
                        // die();
                        
                        $username = $request['name'];
                        $email = $request['email'];
                        $pass = Hash::make($request['password']);

                        $user_data = User::where(['email'=>$email])->get()->first();
                        // print_r($user_data);
                        // die();
                        if(is_null($user_data))
                        {
                            User::insert([
                                'name' => $username,
                                'email' => $email,
                                'password' => $pass,
                                'created_at' => date('Y-m-d H:i:s')
                            ]);
                            // echo "User created successfully";
                            return response()->json(['error'=>false,'message'=>'User created successfully.']);

                            // die();
                            // echo json_encode(['error'=>false,'data'=>"success"]);
                            // die();

                            // return $this->prepare_response(200,'successfully_created',[]);
                            // return response()->json([$request->all()]);
                            // return response(['error'=>false,'message'=>'User created successfully.']);
                            // echo json_encode(['error'=>false,'message'=>'User created successfully.']);
                            // die();
                            
                        }
                        else{
                            echo "Email already used.";
                            die();
                            //return response()->json(['error'=>true,'message'=>'Email already used.']);
                        }
                    }
                    else{
                        return response()->json(['error'=>true,'message'=>'Please enter your password.']);
                    }
                }
                else{
                    return response()->json(['error'=>true,'message'=>'Please enter valid email format.']);
                }
            }
            else{
                return response()->json(['error'=>true,'message'=>'Please provide your email.']);
            }
        }
        else{
            return response()->json(['error'=>true,'message'=>'Please provide your fullname.']);
        }
    }

    public function getUsers(){
        $users = User::all()->toArray();
        // echo '<pre>';print_r($users);
        return response()->json(['users'=>$users])->header('Content-Type', 'application/json');
        // echo json_encode(['users'=>$users]);
        // die();
    }
}
