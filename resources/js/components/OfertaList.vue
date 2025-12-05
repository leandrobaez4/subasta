<template>
  <div class="oferta-list">
    <h2>Todas las Ofertas Realizadas</h2>

    <div v-if="loading" class="loading">
      Cargando ofertas...
    </div>

    <div v-else-if="ofertas.length === 0" class="sin-datos">
      No hay ofertas registradas
    </div>

    <div v-else class="ofertas-contenedor">
      <div class="ofertas-tabla">
        <div class="tabla-encabezado">
          <div class="col-subasta">Subasta</div>
          <div class="col-dni">DNI</div>
          <div class="col-monto">Monto</div>
          <div class="col-fecha">Fecha y Hora</div>
        </div>
        
        <div
          v-for="oferta in ofertas"
          :key="oferta.id"
          class="tabla-fila"
        >
          <div class="col-subasta">
            <span class="badge">{{ oferta.subasta_nombre }}</span>
          </div>
          <div class="col-dni">{{ mascararDNI(oferta.dni) }}</div>
          <div class="col-monto">${{ formatearNumero(oferta.monto) }}</div>
          <div class="col-fecha">{{ formatearFecha(oferta.created_at) }}</div>
        </div>
      </div>

      <div class="estadisticas-generales">
        <div class="stat-card">
          <div class="stat-valor">{{ ofertas.length }}</div>
          <div class="stat-etiqueta">Total de Ofertas</div>
        </div>
        <div class="stat-card">
          <div class="stat-valor">${{ formatearNumero(sumaTotal) }}</div>
          <div class="stat-etiqueta">Suma de Ofertas</div>
        </div>
        <div class="stat-card">
          <div class="stat-valor">${{ formatearNumero(promedio) }}</div>
          <div class="stat-etiqueta">Promedio</div>
        </div>
        <div class="stat-card">
          <div class="stat-valor">${{ formatearNumero(ofertaMaxima) }}</div>
          <div class="stat-etiqueta">Oferta Máxima</div>
        </div>
      </div>
    </div>
  </div>
</template>

<script>
import { ref, computed, onMounted } from 'vue'

export default {
  props: {
    loading: {
      type: Boolean,
      default: false,
    },
  },
  setup() {
    const ofertas = ref([])
    const loading = ref(false)

    const sumaTotal = computed(() => {
      return ofertas.value.reduce((sum, oferta) => sum + oferta.monto, 0)
    })

    const promedio = computed(() => {
      return ofertas.value.length > 0 ? sumaTotal.value / ofertas.value.length : 0
    })

    const ofertaMaxima = computed(() => {
      return ofertas.value.length > 0 
        ? Math.max(...ofertas.value.map(o => o.monto))
        : 0
    })

    const formatearFecha = (fecha) => {
      const date = new Date(fecha)
      return date.toLocaleDateString('es-ES', { 
        year: 'numeric', 
        month: 'short', 
        day: 'numeric',
        hour: '2-digit',
        minute: '2-digit',
      })
    }

    const formatearNumero = (numero) => {
      return new Intl.NumberFormat('es-ES', {
        minimumFractionDigits: 2,
        maximumFractionDigits: 2,
      }).format(numero)
    }

    const mascararDNI = (dni) => {
      if (!dni || dni.length < 4) return dni
      return dni.substring(0, dni.length - 4) + '****'
    }

    const cargarOfertas = async () => {
      loading.value = true
      try {
        const response = await fetch('/api/ofertas')
        ofertas.value = await response.json()
      } catch (error) {
        console.error('Error al cargar ofertas:', error)
      } finally {
        loading.value = false
      }
    }

    onMounted(() => {
      cargarOfertas()
    })

    return {
      ofertas,
      loading,
      sumaTotal,
      promedio,
      ofertaMaxima,
      formatearFecha,
      formatearNumero,
      mascararDNI,
    }
  }
}
</script>

<style scoped>
.oferta-list {
  width: 100%;
}

.oferta-list h2 {
  color: #333;
  margin-bottom: 25px;
  font-size: 1.8em;
}

.loading,
.sin-datos {
  text-align: center;
  padding: 40px 20px;
  color: #999;
  font-size: 1.1em;
}

.ofertas-contenedor {
  display: flex;
  flex-direction: column;
  gap: 30px;
}

.ofertas-tabla {
  border: 1px solid #e0e0e0;
  border-radius: 12px;
  overflow: hidden;
  box-shadow: 0 2px 8px rgba(0, 0, 0, 0.1);
}

.tabla-encabezado {
  display: grid;
  grid-template-columns: 2fr 1fr 1fr 2fr;
  background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
  color: white;
  padding: 15px;
  font-weight: 600;
  font-size: 0.95em;
}

.tabla-fila {
  display: grid;
  grid-template-columns: 2fr 1fr 1fr 2fr;
  padding: 15px;
  border-bottom: 1px solid #f0f0f0;
  color: #333;
  transition: all 0.3s ease;
  align-items: center;
}

.tabla-fila:hover {
  background: #f9f9f9;
  transform: scale(1.01);
}

.tabla-fila:last-child {
  border-bottom: none;
}

.col-subasta .badge {
  background: #e7f3ff;
  color: #0056b3;
  padding: 6px 12px;
  border-radius: 20px;
  font-size: 0.9em;
  font-weight: 600;
}

.col-monto {
  font-weight: 700;
  color: #28a745;
  font-size: 1.05em;
}

.estadisticas-generales {
  display: grid;
  grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
  gap: 15px;
}

.stat-card {
  background: linear-gradient(135deg, #667eea15 0%, #764ba215 100%);
  border: 2px solid #667eea;
  border-radius: 12px;
  padding: 20px;
  text-align: center;
  transition: all 0.3s ease;
}

.stat-card:hover {
  transform: translateY(-5px);
  box-shadow: 0 5px 15px rgba(102, 126, 234, 0.2);
}

.stat-valor {
  font-size: 2em;
  font-weight: 700;
  color: #667eea;
  margin-bottom: 8px;
}

.stat-etiqueta {
  color: #666;
  font-weight: 600;
  font-size: 0.95em;
  text-transform: uppercase;
}

@media (max-width: 1024px) {
  .tabla-encabezado,
  .tabla-fila {
    grid-template-columns: 1fr 1fr;
  }
}

@media (max-width: 768px) {
  .tabla-encabezado {
    display: none;
  }

  .tabla-fila {
    grid-template-columns: 1fr;
    gap: 10px;
    padding: 20px;
    border: 1px solid #e0e0e0;
    border-radius: 8px;
    margin-bottom: 10px;
  }

  .tabla-fila:last-child {
    border: 1px solid #e0e0e0;
  }

  .col-subasta::before,
  .col-dni::before,
  .col-monto::before,
  .col-fecha::before {
    content: attr(data-label);
    font-weight: 600;
    display: block;
    margin-bottom: 5px;
    color: #666;
  }
}
</style>
