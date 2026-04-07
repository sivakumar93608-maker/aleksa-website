@extends('layouts.app')

@section('title', 'Login')

@section('content')
    <section style="min-height: calc(100vh - 200px); display: flex; align-items: center; justify-content: center; padding: 2rem 0;">
        <div style="width: 100%; max-width: 420px;">
            <!-- Logo/Branding -->
            <div style="text-align: center; margin-bottom: 2rem;">
                <div style="font-size: 2rem; color: var(--cyan); font-weight: 700; margin-bottom: 0.5rem;">ALEKSA</div>
                <p style="color: var(--text-muted);">Access your account</p>
            </div>

            <!-- Login Card -->
            <div style="background: linear-gradient(135deg, rgba(26, 35, 50, 0.8) 0%, rgba(15, 23, 42, 0.9) 100%); border: 1px solid rgba(0, 217, 255, 0.2); padding: 2.5rem; border-radius: 16px; box-shadow: 0 20px 60px rgba(0, 0, 0, 0.3);">
                
                <h1 style="text-align: center; margin-bottom: 2rem; color: white; font-size: 2rem;">Welcome Back</h1>

                @if($errors->any())
                    <div style="background: rgba(220, 38, 38, 0.1); border: 1px solid rgba(220, 38, 38, 0.5); color: #fca5a5; padding: 1rem; border-radius: 8px; margin-bottom: 1.5rem;">
                        <div style="font-weight: 600; margin-bottom: 0.5rem; display: flex; align-items: center; gap: 0.5rem;">
                            <span>⚠️</span> Login Failed
                        </div>
                        @foreach($errors->all() as $error)
                            <p style="font-size: 0.9rem; margin-bottom: 0.25rem;">• {{ $error }}</p>
                        @endforeach
                    </div>
                @endif

                <form method="POST" action="{{ route('login') }}">
                    @csrf

                    <!-- Email Input -->
                    <div style="margin-bottom: 1.5rem;">
                        <label for="email" style="display: block; margin-bottom: 0.75rem; color: white; font-weight: 600; font-size: 0.95rem;">Email Address</label>
                        <input type="email" id="email" name="email" value="{{ old('email') }}" required autofocus 
                            style="width: 100%; padding: 0.85rem 1rem; background: rgba(0, 0, 0, 0.3); border: 1px solid rgba(0, 217, 255, 0.2); border-radius: 8px; font-size: 1rem; color: white; transition: all 0.3s;" 
                            onfocus="this.style.borderColor='var(--cyan)'; this.style.boxShadow='0 0 15px rgba(0, 217, 255, 0.2)'" 
                            onblur="this.style.borderColor='rgba(0, 217, 255, 0.2)'; this.style.boxShadow='none'">
                        @error('email')
                            <p style="color: #fca5a5; font-size: 0.85rem; margin-top: 0.5rem;">{{ $message }}</p>
                        @enderror
                    </div>

                    <!-- Password Input -->
                    <div style="margin-bottom: 1rem;">
                        <label for="password" style="display: block; margin-bottom: 0.75rem; color: white; font-weight: 600; font-size: 0.95rem;">Password</label>
                        <input type="password" id="password" name="password" required 
                            style="width: 100%; padding: 0.85rem 1rem; background: rgba(0, 0, 0, 0.3); border: 1px solid rgba(0, 217, 255, 0.2); border-radius: 8px; font-size: 1rem; color: white; transition: all 0.3s;" 
                            onfocus="this.style.borderColor='var(--cyan)'; this.style.boxShadow='0 0 15px rgba(0, 217, 255, 0.2)'" 
                            onblur="this.style.borderColor='rgba(0, 217, 255, 0.2)'; this.style.boxShadow='none'">
                        @error('password')
                            <p style="color: #fca5a5; font-size: 0.85rem; margin-top: 0.5rem;">{{ $message }}</p>
                        @enderror
                    </div>

                    <!-- Remember Me -->
                    <div style="margin-bottom: 2rem; display: flex; align-items: center;">
                        <label style="display: flex; align-items: center; gap: 0.75rem; cursor: pointer; transition: all 0.3s;">
                            <input type="checkbox" name="remember" {{ old('remember') ? 'checked' : '' }} style="accent-color: var(--cyan); cursor: pointer; width: 18px; height: 18px;">
                            <span style="color: var(--text-muted); font-weight: 500;">Remember me</span>
                        </label>
                    </div>

                    <!-- Login Button -->
                    <button type="submit" class="btn" style="width: 100%; padding: 0.9rem; font-size: 1rem; font-weight: 600; margin-bottom: 1.5rem; background: linear-gradient(135deg, var(--cyan) 0%, #00b8d4 100%); box-shadow: 0 10px 30px rgba(0, 217, 255, 0.3); transition: all 0.3s;" 
                        onmouseover="this.style.boxShadow='0 15px 40px rgba(0, 217, 255, 0.5)'; this.style.transform='translateY(-2px)'" 
                        onmouseout="this.style.boxShadow='0 10px 30px rgba(0, 217, 255, 0.3)'; this.style.transform='translateY(0)'">
                        Sign In
                    </button>
                </form>

                <!-- Forgot Password Link -->
                <div style="text-align: center; margin-bottom: 1.5rem;">
                    @if(Route::has('password.request'))
                        <a href="{{ route('password.request') }}" style="color: var(--cyan); text-decoration: none; font-weight: 500; transition: color 0.3s; font-size: 0.9rem;" onmouseover="this.style.color='#00ffff'" onmouseout="this.style.color='var(--cyan)'">
                            Forgot your password?
                        </a>
                    @endif
                </div>

                <!-- Divider -->
                <div style="display: flex; align-items: center; gap: 1rem; margin-bottom: 1.5rem;">
                    <div style="flex: 1; height: 1px; background: rgba(0, 217, 255, 0.1);"></div>
                    <span style="color: var(--text-muted); font-size: 0.85rem;">New to Aleksa?</span>
                    <div style="flex: 1; height: 1px; background: rgba(0, 217, 255, 0.1);"></div>
                </div>

                <!-- Register Link -->
                <a href="{{ route('register') }}" class="btn" style="width: 100%; padding: 0.9rem; text-align: center; background: rgba(0, 217, 255, 0.1); border: 1px solid rgba(0, 217, 255, 0.3); color: var(--cyan); font-weight: 600; transition: all 0.3s;" 
                    onmouseover="this.style.background='rgba(0, 217, 255, 0.2)'; this.style.borderColor='var(--cyan)'" 
                    onmouseout="this.style.background='rgba(0, 217, 255, 0.1)'; this.style.borderColor='rgba(0, 217, 255, 0.3)'">
                    Create Account
                </a>
            </div>

            <!-- Footer Info -->
            <div style="text-align: center; margin-top: 2rem; color: var(--text-muted); font-size: 0.85rem;">
                <p>By signing in, you agree to our <a href="#" style="color: var(--cyan); text-decoration: none;">Terms of Service</a> and <a href="#" style="color: var(--cyan); text-decoration: none;">Privacy Policy</a></p>
            </div>
        </div>
    </section>
@endsection
