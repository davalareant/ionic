<template>
  <ion-page>
    <ion-content class="bg">
      <div class="wrapper">
        <div class="card">
          <h2>Login</h2>
          <ion-input v-model="email" fill="outline" label="Email" label-placement="floating" />
          <ion-input v-model="password" type="password" fill="outline" label="Password" label-placement="floating" />
          <ion-button expand="block" @click="login">Masuk</ion-button>
          <p>Belum punya akun? <span class="link" @click="goRegister">Daftar</span></p>
        </div>
      </div>
    </ion-content>
  </ion-page>
</template>

<script setup>
import { ref } from 'vue'
import { IonPage, IonContent, IonInput, IonButton } from '@ionic/vue'
import { useRouter } from 'vue-router'
import axios from 'axios'

const router = useRouter()
const email = ref('')
const password = ref('')

const login = async () => {
  try {
    const res = await axios.post('http://localhost/aplikasiVue/server/login.php', {
      email: email.value,
      password: password.value,
    })
    if (res.data.status === 'success') {
      localStorage.setItem('user', JSON.stringify(res.data.user))
      localStorage.setItem('api_key', res.data.api_key)
      axios.defaults.headers.common['X-API-KEY'] = res.data.api_key
      window.alert('Login berhasil!')
      router.push('/tabs/tab1')
    } else {
      window.alert('Gagal: ' + res.data.message)
    }
  } catch {
    window.alert('Tidak dapat terhubung ke server.')
  }
}

const goRegister = () => router.push('/register')
</script>

<style scoped>
.bg { --background: #f5f5f5; display: flex; justify-content: center; align-items: center; }
.wrapper { display: flex; justify-content: center; align-items: center; min-height: 100vh; }
.card {
  background: #ffffff;
  padding: 2rem;
  border-radius: 12px;
  width: 300px;
  box-shadow: 0 0 10px rgba(0,0,0,0.05);
  text-align: center;
}
h2 { margin-bottom: 1rem; color: #222; font-weight: 600; }
ion-input { margin-bottom: 1rem; }
ion-button {
  --background: #222;
  --color: #fff;
  --border-radius: 6px;
  margin-top: 0.5rem;
}
p { margin-top: 1rem; color: #555; font-size: 14px; }
.link { color: #000; cursor: pointer; text-decoration: underline; }

/* ====== Global Input Style ====== */
input,
textarea,
select,
ion-input,
ion-textarea,
ion-select {
  --color: #000 !important;             /* Untuk Ion Components */
  --background: #fff !important;
  color: #000 !important;               /* Untuk elemen native */
  background-color: #fff !important;
  caret-color: #000;                    /* Warna kursor */
}

/* Placeholder biar nggak putih juga */
input::placeholder,
textarea::placeholder,
ion-input::part(native)::placeholder {
  color: #555 !important;
}

/* Pastikan border juga tidak gelap banget */
input,
textarea,
select {
  border: 1px solid #ccc !important;
  border-radius: 6px;
  padding: 8px;
}

/* Fokus biar tetap kelihatan */
input:focus,
textarea:focus,
select:focus {
  outline: none;
  border-color: #777;
  background-color: #fff;
}

</style>
