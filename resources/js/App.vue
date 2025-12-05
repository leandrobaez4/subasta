<template>
  <div class="app-container">
    <header class="app-header">
      <h1>🏆 Sistema de Subastas</h1>
      <nav class="navigation">
        <button 
          @click="activeTab = 'subastas'" 
          :class="['nav-btn', activeTab === 'subastas' ? 'active' : '']"
        >
          Subastas
        </button>
        <button 
          @click="activeTab = 'crear'" 
          :class="['nav-btn', activeTab === 'crear' ? 'active' : '']"
        >
          Crear Subasta
        </button>
        <button 
          @click="activeTab = 'ofertas'" 
          :class="['nav-btn', activeTab === 'ofertas' ? 'active' : '']"
        >
          Todas las Ofertas
        </button>
      </nav>
    </header>

    <main class="app-main">
      <!-- Crear Subasta -->
      <div v-if="activeTab === 'crear'" class="section">
        <CreateSubasta @subasta-created="cargarSubastas" />
      </div>

      <!-- Listar Subastas -->
      <div v-if="activeTab === 'subastas'" class="section">
        <SubastaList 
          :subastas="subastas" 
          :loading="loadingSubastas"
          @subasta-selected="selectedSubastaId = $event"
        />
        
        <!-- Detalle de Subasta y Ofertas -->
        <div v-if="selectedSubastaId" class="subasta-detail">
          <SubastaDetail 
            :subastaId="selectedSubastaId"
            @close="selectedSubastaId = null"
            @ofertas-updated="cargarSubastas"
          />
        </div>
      </div>

      <!-- Todas las Ofertas -->
      <div v-if="activeTab === 'ofertas'" class="section">
        <OfertaList :loading="loadingOfertas" />
      </div>
    </main>
  </div>
</template>

<script>
import { ref, onMounted } from 'vue'
import CreateSubasta from './components/CreateSubasta.vue'
import SubastaList from './components/SubastaList.vue'
import SubastaDetail from './components/SubastaDetail.vue'
import OfertaList from './components/OfertaList.vue'

export default {
  components: {
    CreateSubasta,
    SubastaList,
    SubastaDetail,
    OfertaList,
  },
  setup() {
    const activeTab = ref('subastas')
    const subastas = ref([])
    const loadingSubastas = ref(false)
    const loadingOfertas = ref(false)
    const selectedSubastaId = ref(null)

    const cargarSubastas = async () => {
      loadingSubastas.value = true
      try {
        const response = await fetch('/api/subastas')
        subastas.value = await response.json()
      } catch (error) {
        console.error('Error al cargar subastas:', error)
      } finally {
        loadingSubastas.value = false
      }
    }

    onMounted(() => {
      cargarSubastas()
    })

    return {
      activeTab,
      subastas,
      loadingSubastas,
      loadingOfertas,
      selectedSubastaId,
      cargarSubastas,
    }
  }
}
</script>

<style scoped>
.app-container {
  min-height: 100vh;
  background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
}

.app-header {
  background: rgba(255, 255, 255, 0.95);
  padding: 30px 20px;
  border-radius: 15px;
  box-shadow: 0 10px 30px rgba(0, 0, 0, 0.2);
  margin-bottom: 30px;
}

.app-header h1 {
  color: #333;
  margin-bottom: 20px;
  font-size: 2.5em;
  text-align: center;
}

.navigation {
  display: flex;
  gap: 15px;
  justify-content: center;
  flex-wrap: wrap;
}

.nav-btn {
  padding: 12px 25px;
  border: none;
  border-radius: 8px;
  background: #f0f0f0;
  color: #333;
  font-size: 1em;
  font-weight: 600;
  cursor: pointer;
  transition: all 0.3s ease;
}

.nav-btn:hover {
  background: #e0e0e0;
  transform: translateY(-2px);
}

.nav-btn.active {
  background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
  color: white;
  box-shadow: 0 5px 15px rgba(102, 126, 234, 0.4);
}

.app-main {
  background: rgba(255, 255, 255, 0.95);
  border-radius: 15px;
  padding: 30px;
  box-shadow: 0 10px 30px rgba(0, 0, 0, 0.2);
  min-height: 500px;
}

.section {
  animation: fadeIn 0.3s ease;
}

.subasta-detail {
  margin-top: 30px;
  padding-top: 30px;
  border-top: 2px solid #eee;
}

@keyframes fadeIn {
  from {
    opacity: 0;
    transform: translateY(10px);
  }
  to {
    opacity: 1;
    transform: translateY(0);
  }
}

@media (max-width: 768px) {
  .app-header {
    padding: 20px 15px;
  }

  .app-header h1 {
    font-size: 1.8em;
    margin-bottom: 15px;
  }

  .navigation {
    gap: 10px;
  }

  .nav-btn {
    padding: 10px 15px;
    font-size: 0.9em;
  }

  .app-main {
    padding: 15px;
  }
}
</style>
