<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class testing
{
    /**
     * Handle an incoming request.
     *
     * @param  \Closure(\Illuminate\Http\Request): (\Symfony\Component\HttpFoundation\Response)  $next
     */
    public function handle(Request $request, Closure $next): Response
    {
// session()->put('user_type','vendor');
// $user_type =  session()->get('user_type');

// if($user_type=='terminated'){
//     return response()->json([
//         'success'=>false,
//         'massage'=>'Access denied ::: '.$user_type,
//     ]);
// }else{
//     if($user_type=='admin')
//     {
//         return redirect()->route('welcome');
//     }
//     elseif($user_type=='vendor'){
//         return response()->json([
//             'success'=>false,
//             'massage'=>'Access Grant'.$user_type,
//         ]);
//     }
//     elseif($user_type=='consumer'){
//         return response()->json([
//             'success'=>false,
//             'massage'=>'Access Grant'.$user_type,
//         ]);
//     }
//     else{
//         return response()->json([
//             'success'=>false,
//             'massage'=>'Access denied',
//         ]);
//     }
// }
//     session()->put('user_type','jojo');

//     $user_type= session()->get('user_type');

//       if(!$user_type){
//         return response()->json([
//             'success'=>false,
//             'massage'=>'Admin Not Found',
//         ]);
//       }
//       else{
//         if($user_type != 'admin'){
//             return response()->json([
//                 'success'=>false,
//                 'massage'=>'Access Denied',
//             ]);
//         }
//       }


//         return $next($request);
        
//     }
// }

//   session()->put('$user_type','admin');
//   $user_type = session()->get('user_type');

//   if($user_type !='admin'){
//        return redirect()->route('welcome');
//   }
//   else{
//     return response()->json([
//         'success'=>true,
//         'Massage'=>'Deployment site',
//     ]);
//   }


    //  session()->put('user_type','19');
    //  $user_type = session()->get('user_type');

    //  if($user_type <='18'){
    //       return redirect()->route('welcome');
    //  }
    //  else{
    //     return response()->json([
    //         'success'=>True,
    //         'massage'=>'You Can Access Because your Age is +18',
    //     ]);
    //  }


    
    }
}