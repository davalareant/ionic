<template>
  <ion-page>
    <ion-content class="bg">
      <div class="wrapper">
        <div class="card">
          <h2>Logout</h2>
          <p>Kamu yakin ingin keluar?</p>
          <ion-button expand="block" color="dark" @click="logout">Logout</ion-button>
        </div>
      </div>
    </ion-content>
  </ion-page>
</template>

<script setup>
import { IonPage, IonContent, IonButton } from '@ionic/vue';

const logout = () => {
  localStorage.removeItem('user');
  localStorage.removeItem('api_key');
  window.location.href = '/login';
};
</script>

<style scoped>
.bg { --background: #f5f5f5; display: flex; justify-content: center; align-items: center; min-height: 100vh; }
.wrapper { display: flex; justify-content: center; align-items: center; width: 100%; }
.card { background: #fff; padding: 2rem; border-radius: 12px; width: 300px; box-shadow: 0 0 10px rgba(0,0,0,0.05); text-align: center; }
h2 { margin-bottom: 1rem; color: #222; }
p { margin-bottom: 1.5rem; color: #555; }
ion-button { --background: #222; --color: #fff; }

/* Pastikan semua teks di dalam card CRUD berwarna hitam */
.crud-card,
.crud-card * {
  color: #000 !important;
}

/* Jika ada card daftar item */
.item-card,
.item-card * {
  color: #000 !important;
  background-color: #fff !important;
}

/* Pastikan placeholder dan border seragam */
input,
textarea {
  color: #000 !important;
  background-color: #fff !important;
  border: 1px solid #ccc !important;
}

</style>
