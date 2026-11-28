const {createApp}=Vue;
createApp({
 data(){return {page:'home',products:[],employees:[],loggedIn:false,username:'',password:'',error:'',busy:false,editing:false,form:{emp_id:null,first_name:'',last_name:'',address:'',phone:'',image:''},selectedFile:null,modal:null};},
 async mounted(){this.modal=new bootstrap.Modal(document.getElementById('employeeModal'));await this.checkSession();await this.loadProducts();},
 methods:{
  async request(url,options={}){const r=await fetch('api/'+url,{credentials:'same-origin',...options});const data=await r.json();if(!r.ok||data.success===false)throw new Error(data.message||'เกิดข้อผิดพลาด');return data;},
  async loadProducts(){try{const d=await this.request('products.php');this.products=d.data||[];}catch(e){this.error=e.message;}},
  async checkSession(){try{const d=await this.request('auth.php?action=check');this.loggedIn=!!d.loggedIn;}catch(e){this.loggedIn=false;}},
  async login(){this.busy=true;this.error='';try{await this.request('auth.php?action=login',{method:'POST',headers:{'Content-Type':'application/json'},body:JSON.stringify({username:this.username,password:this.password})});this.loggedIn=true;this.page='employees';this.password='';await this.loadEmployees();}catch(e){this.error=e.message;}finally{this.busy=false;}},
  async logout(){try{await this.request('auth.php?action=logout',{method:'POST'});}finally{this.loggedIn=false;this.page='home';}},
  async loadEmployees(){if(!this.loggedIn){this.page='login';return;}this.error='';try{const d=await this.request('employees.php');this.employees=d.data||[];}catch(e){this.error=e.message;if(e.message.includes('เข้าสู่ระบบ'))this.page='login';}},
  openAdd(){this.editing=false;this.selectedFile=null;this.form={emp_id:null,first_name:'',last_name:'',address:'',phone:'',image:''};this.modal.show();},
  openEdit(e){this.editing=true;this.selectedFile=null;this.form={...e};this.modal.show();},
  pickImage(e){this.selectedFile=e.target.files[0]||null;},
  async saveEmployee(){this.busy=true;this.error='';try{const fd=new FormData();Object.entries(this.form).forEach(([k,v])=>{if(v!==null&&k!=='image')fd.append(k,v??'')});if(this.selectedFile)fd.append('image',this.selectedFile);fd.append('action',this.editing?'update':'create');await this.request('employees.php',{method:'POST',body:fd});this.modal.hide();await this.loadEmployees();}catch(e){this.error=e.message;alert(e.message);}finally{this.busy=false;}},
  async removeEmployee(e){if(!confirm(`ยืนยันการลบ ${e.first_name} ${e.last_name} หรือไม่?`))return;try{await this.request('employees.php',{method:'POST',headers:{'Content-Type':'application/json'},body:JSON.stringify({action:'delete',emp_id:e.emp_id})});await this.loadEmployees();}catch(err){this.error=err.message;}},
  money(v){return Number(v||0).toLocaleString('th-TH',{minimumFractionDigits:2,maximumFractionDigits:2});},
  productImage(v){return v?'uploads/'+encodeURIComponent(v):'https://placehold.co/500x400?text=Product';},
  employeeImage(v){return v?'uploads/'+encodeURIComponent(v):'https://placehold.co/100x100?text=User';},
  imageError(e){e.target.src='https://placehold.co/300x220?text=No+Image';}
 }
}).mount('#app');