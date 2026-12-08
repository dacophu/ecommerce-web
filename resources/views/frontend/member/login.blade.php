 @extends('frontend.layout.main')

 @section('content')
 <section id="form"><!--form-->
     <div class="container">
         <div class="row">
             <div class="col-sm-4 col-sm-offset-1">
                 <div class="login-form"><!--login form-->
                     <h2>Login to your account</h2>
                     <form action="{{('/member/login')}}" method="POST">
                         @csrf
                         <input type="email" name="email" placeholder="Email Address" />
                         <input type="password" name="password" placeholder="Password" />
                         <span>
                             <input type="checkbox" class="checkbox" name="remember_me">
                             Keep me signed in
                         </span>
                         <a href="{{url('/member/register')}}">Signup new account ?</a>
                         <a href="{{url('/member/forget-password')}}">Forgot password ?</a>
                         <button type="submit" class="btn btn-default">Login</button>
                     </form>
                     @if($errors->any())
                     <div class="alert alert-danger alert-dismissible">
                         <button type="button" class="close" data-dismiss="alert" aria-hidden="true"></button>
                         <h4><i class="icon fa fa-check"></i>Thông báo</h4>
                         <ul>
                             @foreach($errors->all() as $error)
                             <li>{{$error}}</li>
                             @endforeach
                         </ul>
                     </div>
                     @endif
                 </div><!--/login form-->
             </div>

         </div>
     </div>
 </section><!--/form-->
 @endsection