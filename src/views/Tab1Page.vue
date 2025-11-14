<template>
  <ion-page>
    <ion-content class="bg">
      <div class="wrapper">
        <div class="card">
          <h2>Data Item</h2>
          <ion-input v-model="judul" fill="outline" label="Judul" label-placement="floating" />
          <ion-input v-model="deskripsi" fill="outline" label="Deskripsi" label-placement="floating" />
          <ion-button expand="block" @click="saveItem">{{ editMode ? 'Update' : 'Tambah' }}</ion-button>

          <div v-if="items.length" class="list">
            <div v-for="item in items" :key="item.id" class="item">
              <div class="item-text">
                <strong>{{ item.judul }}</strong>
                <p>{{ item.deskripsi }}</p>
              </div>
              <div class="item-actions">
                <ion-button size="small" fill="outline" @click="editItem(item)">Edit</ion-button>
                <ion-button size="small" color="danger" fill="outline" @click="deleteItem(item.id)">Hapus</ion-button>
              </div>
            </div>
          </div>
          <p v-else class="empty">Tidak ada data.</p>
        </div>
      </div>
    </ion-content>
  </ion-page>
</template>

<script setup>
import { ref, onMounted } from 'vue'
import { IonPage, IonContent, IonInput, IonButton } from '@ionic/vue'
import axios from 'axios'

const apiUrl = 'http://localhost/aplikasiVue/server/crud.php'
const items = ref([])
const judul = ref('')
const deskripsi = ref('')
const editId = ref(null)
const editMode = ref(false)

const getItems = async () => {
  try {
    const res = await axios.get(apiUrl)
    if (res.data.status === 'success') items.value = res.data.items
  } catch {
    window.alert('Gagal memuat data.')
  }
}

const saveItem = async () => {
  if (!judul.value || !deskripsi.value) return window.alert('Lengkapi semua field!')
  try {
    if (editMode.value) {
      await axios.put(apiUrl, { id: editId.value, judul: judul.value, deskripsi: deskripsi.value })
      window.alert('Data berhasil diperbarui!')
    } else {
      await axios.post(apiUrl, { judul: judul.value, deskripsi: deskripsi.value })
      window.alert('Data berhasil ditambahkan!')
    }
    judul.value = ''
    deskripsi.value = ''
    editMode.value = false
    getItems()
  } catch {
    window.alert('Gagal menyimpan data.')
  }
}

const editItem = (item) => {
  judul.value = item.judul
  deskripsi.value = item.deskripsi
  editId.value = item.id
  editMode.value = true
}

const deleteItem = async (id) => {
  if (!confirm('Yakin ingin menghapus item ini?')) return
  try {
    await axios.delete(apiUrl, { data: { id } })
    window.alert('Data berhasil dihapus!')
    getItems()
  } catch {
    window.alert('Gagal menghapus data.')
  }
}

onMounted(() => getItems())
</script>

<style scoped>
.bg { --background: #f5f5f5; }
.wrapper { display: flex; justify-content: center; padding-top: 2rem; }
.card {
  background: #fff;
  padding: 2rem;
  border-radius: 12px;
  width: 90%;
  max-width: 400px;
  box-shadow: 0 0 10px rgba(0,0,0,0.05);
}
h2 { margin-bottom: 1rem; color: #222; text-align: center; }
ion-input { margin-bottom: 1rem; }
ion-button { --background: #222; --color: #fff; margin-top: 0.5rem; }
.list { margin-top: 1rem; }
.item {
  background: #fff;
  border: 1px solid #ddd;
  border-radius: 6px;
  padding: 0.7rem 0.8rem;
  margin-bottom: 0.6rem;
  display: flex;
  justify-content: space-between;
  align-items: center;
  color: #000;
}
.item-text strong { display: block; font-size: 0.95rem; }
.item-text p { margin: 0.2rem 0 0; font-size: 0.85rem; color: #333; }
.item-actions ion-button {
  --background: transparent;
  --color: #000;
  --border-color: #ccc;
}
.item-actions ion-button[color="danger"] {
  --color: #c0392b;
  --border-color: #c0392b;
}
.empty { text-align: center; color: #555; margin-top: 1rem; }

/* ===== Layout ===== */
.bg {
  --background: #f5f5f5;
}
.wrapper {
  display: flex;
  justify-content: center;
  padding-top: 2rem;
}
.card {
  background: #fff;
  padding: 2rem;
  border-radius: 12px;
  width: 90%;
  max-width: 400px;
  box-shadow: 0 0 10px rgba(0, 0, 0, 0.05);
}
h2 {
  margin-bottom: 1rem;
  color: #222;
  text-align: center;
}

/* ===== Input & Button ===== */
ion-input {
  margin-bottom: 1rem;
}
ion-button {
  --background: #222;
  --color: #fff;
  margin-top: 0.5rem;
}

/* ===== Daftar Item ===== */
.list {
  margin-top: 1rem;
}
.item {
  background: #fff;
  border: 1px solid #ddd;
  border-radius: 6px;
  padding: 0.7rem 0.8rem;
  margin-bottom: 0.6rem;
  display: flex;
  justify-content: space-between;
  align-items: center;
  color: #000;
}
.item-text {
  color: #000;
}
.item-text strong {
  display: block;
  font-size: 0.95rem;
}
.item-text p {
  margin: 0.2rem 0 0;
  font-size: 0.85rem;
  color: #333;
}
.item-actions ion-button {
  --background: transparent;
  --color: #000;
  --border-color: #ccc;
}
.item-actions ion-button[color="danger"] {
  --color: #c0392b;
  --border-color: #c0392b;
}

/* ===== Pesan kosong ===== */
.empty {
  text-align: center;
  color: #555;
  margin-top: 1rem;
}

/* ===== Global Input Style ===== */
input,
textarea,
select,
ion-input,
ion-textarea,
ion-select {
  --color: #000 !important;
  --background: #fff !important;
  color: #000 !important;
  background-color: #fff !important;
  caret-color: #000;
}

input::placeholder,
textarea::placeholder,
ion-input::part(native)::placeholder {
  color: #555 !important;
}

input,
textarea,
select {
  border: 1px solid #ccc !important;
  border-radius: 6px;
  padding: 8px;
}

input:focus,
textarea:focus,
select:focus {
  outline: none;
  border-color: #777;
  background-color: #fff;
}
</style>
