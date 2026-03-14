<template>

<div class="row justify-content-center mt-3">
<div class="col-md-6"  v-if="is_auth">


    <ul class="nav nav-tabs nav-justified mb-3"  >

        <li class="nav-item">
            <button
                class="nav-link"
                :class="{active: activeTab==='registerForm'}"
                @click="activeTab='registerForm'"
            >
                Register
            </button>
        </li>

        <li class="nav-item">
            <button
                class="nav-link btn-info"
                :class="{active: activeTab==='loginForm'}"
                @click="activeTab='loginForm'"
            >
                Login
            </button>
        </li>

    </ul>


    <div class="card p-4 shadow-sm" >
       <p v-if="auth_error" class="text-danger">
                 {{ auth_error }}
            </p>
        <!-- REGISTER -->
        <template v-if="activeTab==='registerForm'">
           
            <h4 class="mb-3">Register</h4>

             <p v-if="register_errors?.message" class="text-danger">
            {{ register_errors.message }}
            </p>


            <div class="mb-3">
                <label class="form-label">Name</label>
                 <input type="text" name="name" class="form-control" v-model="register.name" :class=" register_errors?.name ? 'is-invalid': '' "/>
                <span v-if="register_errors?.name" class="invalid-feedback">{{ register_errors.name[0] }}  </span>
            </div>

            <div class="mb-3">
                <label class="form-label">Email</label>
                <input type="text" class="form-control" name="email" v-model="register.email" :class=" register_errors?.email ? 'is-invalid': ''"/>
           
               <span v-if="register_errors?.email" class="invalid-feedback">{{ register_errors.email[0] }}  </span>
            </div>

            <div class="mb-3">
                <label class="form-label">Password</label>
                <input type="password" name="password" class="form-control" v-model="register.password" :class=" register_errors?.password ? 'is-invalid': ''" />
               <span v-if="register_errors?.password" class="invalid-feedback">{{ register_errors.password[0] }}  </span>
            </div>
             <div class="mb-3">
                <label class="form-label">Confirm Password</label>
                <input type="password"  name="password_confirmation" class="form-control" v-model="register.password_confirmation"  :class="register_errors?.password_confirmation ? 'is-invalid' : ''"    />
                
                <span v-if="register_errors?.password_confirmation" class="invalid-feedback">{{ register_errors.password_confirmation[0] }}  </span>
                
            </div>

            <button class="btn btn-primary w-100" @click="registerUser" :disabled="is_register">
                Register Now!
                 <span v-if="is_register">
                <i class="fa fa-spinner fa-spin"></i>
                </span>
            </button>

        </template>


        <!-- LOGIN -->
        <template v-if="activeTab==='loginForm'" >

            <h4 class="mb-3">Login</h4>  

             
         
          
            <div class="mb-3">
                <label class="form-label">Email</label>
                <input type="text" class="form-control" name="email" v-model="login.email" :class=" login_errors?.email ? 'is-invalid': ''"/>           
               <span v-if="login_errors?.email" class="invalid-feedback">{{ login_errors.email[0] }}  </span>
            </div>

            <div class="mb-3">
                <label class="form-label">Password</label>
                <input type="password" name="password" class="form-control" v-model="login.password" :class=" login_errors?.password ? 'is-invalid': ''" />
               <span v-if="login_errors?.password" class="invalid-feedback">{{ login_errors.password[0] }}  </span>
            </div>

            <button class="btn btn-success w-100" @click="loginUser" :disabled="is_login">
                Login
                <span v-if="is_login">
                <i class="fa fa-spinner fa-spin"></i>
                </span>
            </button>

        </template>

    </div>
    </div>
    <div class="col-md-6"  v-if="!is_auth">
      
            <a class="btn btn-sm btn-info" href="javascript:void(0)" @click="logout">Logout</a>
        
    <h1> Welcome {{profile.name}}!</h1>

</div>
</div>

</template>


<script setup>
import { ref,onMounted  } from 'vue'


const activeTab = ref('registerForm')
const register = ref({name:"",email:"",password:"",password_confirmation:""})
const login = ref({email:"",password:""})
const register_errors = ref({})
const login_errors = ref({})
const is_register = ref(false)
const is_login = ref(false)
const is_auth  = ref(true)
const profile  = ref({})
const auth_error  = ref("")


//Methods
 const registerUser = async () => {
    
         is_register.value = true
         await axios.get('/sanctum/csrf-cookie');
         await axios.post(`/api/register`, register.value).then(({data})=>{
                getUser()
                
            }).catch((error)=>{         
                if (error.response?.status === 422) {
                     auth_error.value = ""
                    Object.keys(register_errors).forEach(key => delete register_errors[key])
                    Object.assign(register_errors, error.response.data.errors)
                } else {    
                     Object.keys(register_errors).forEach(key => delete register_errors[key])               
                    auth_error.value = error.response?.data?.message
                }      
            }).finally(()=>{
                 is_register.value = false  // STOP LOADING 
                 //reset(register,register_errors)
            })
        
      
    
  
 }

 const loginUser = async() =>{

         is_login.value = true
         await axios.get('/sanctum/csrf-cookie');
         await axios.post(`/api/login`, login.value).then(({data})=>{
                getUser()
                
                
            }).catch((error)=>{  
                if (error.response?.status === 422) {
                    auth_error.value  = ""
                    Object.keys(login_errors).forEach(key => delete login_errors[key])
                    Object.assign(login_errors, error.response.data.errors)
                } else {
                     Object.keys(login_errors).forEach(key => delete login_errors[key])
                    auth_error.value = error.response?.data?.message
                }              
                                
            }).finally(()=>{
                 is_login.value = false  // STOP LOADING 
                 //reset(login,login_errors)
            })
        
   
    
 }

const getUser = async () => {
           
    await axios.get(`/api/profile`).then(({data})=>{
        // user logged in
        is_auth.value = false 
        profile.value = data.data
        localStorage.setItem("User", JSON.stringify(data.data));
        
        
    })
   
}

const logout = async () => {
    await axios.post('api/logout/').then(({data})=>{
        
        is_auth.value = true
        profile.value = {}
        localStorage.removeItem("User");
        reset()
    }).catch((error)=>{        
        console.log(error.response)
    })
}

const reset = () =>{
  auth_error.value = ""
  Object.keys(login_errors).forEach(key => delete login_errors[key])
  Object.keys(register_errors).forEach(key => delete register_errors[key])
   login.value = {
    email: "",
    password: ""
    }

    register.value = {
    name: "",
    email: "",
    password: "",
    password_confirmation: ""
    }

}

const checklogin =() =>{
   let user = localStorage.getItem("User");
   
   if(user){
    profile.value = JSON.parse(user)
    is_auth.value = false
   }
}

onMounted(() => {
  checklogin()
})
</script>