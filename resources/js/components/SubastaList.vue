<template>
  <div class="subasta-list">
    <h2>Listado de Subastas</h2>
    
    <div v-if="loading" class="loading">
      Cargando subastas...
    </div>

    <div v-else-if="subastas.length === 0" class="sin-datos">
      No hay subastas registradas. ¡Crea una nueva!
    </div>

    <div v-else class="subastas-grid">
      <div 
        v-for="subasta in subastas" 
        :key="subasta.id"
        class="subasta-card"
        @click="$emit('subasta-selected', subasta.id)"
      >
        <div class="card-header">
          <h3>{{ subasta.nombre_vendedor }}</h3>
          <span class="fecha">{{ formatearFecha(subasta.fecha_realizacion) }}</span>
        </div>

        <div class="card-body">
          <p class="descripcion">{{ subasta.descripcion.substring(0, 100) }}...</p>
          
          <div class="precios">
            <div class="precio-item">
              <span class="label">Precio Inicial:</span>
              <span class="valor">${{ formatearNumero(subasta.precio_inicial) }}</span>
            </div>
            <div class="precio-item">
              <span class="label">Oferta Máxima:</span>
              <span class="valor mayor">${{ formatearNumero(subasta.oferta_maxima) }}</span>
            </div>
          </div>

          <div class="estadisticas">
            <div class="stat">
              <span class="cantidad">{{ subasta.cantidad_ofertas }}</span>
              <span class="etiqueta">Ofertas</span>
            </div>
            <div v-if="subasta.ganador" class="stat ganador">
              <span class="dni">{{ mascararDNI(subasta.ganador.dni) }}</span>
              <span class="etiqueta">Ganador</span>
            </div>
          </div>
        </div>

        <div class="card-footer">
          <button class="btn-ver">Ver Detalles</button>
        </div>
      </div>
    </div>
  </div>
</template>

<script>
import { computed } from 'vue'

export default {
  props: {
    subastas: {
      type: Array,
      required: true,
    },
    loading: {
      type: Boolean,
      default: false,
    },
  },
  emits: ['subasta-selected'],
  setup() {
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

    return {
      formatearFecha,
      formatearNumero,
      mascararDNI,
    }
  }
}
</script>

<style scoped>
.subasta-list {
  width: 100%;
}

.subasta-list h2 {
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

.subastas-grid {
  display: grid;
  grid-template-columns: repeat(auto-fill, minmax(350px, 1fr));
  gap: 25px;
}

.subasta-card {
  background: white;
  border: 1px solid #e0e0e0;
  border-radius: 12px;
  overflow: hidden;
  transition: all 0.3s ease;
  cursor: pointer;
  display: flex;
  flex-direction: column;
  box-shadow: 0 2px 8px rgba(0, 0, 0, 0.1);
}

.subasta-card:hover {
  transform: translateY(-5px);
  box-shadow: 0 8px 25px rgba(102, 126, 234, 0.2);
  border-color: #667eea;
}

.card-header {
  background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
  color: white;
  padding: 20px;
  display: flex;
  justify-content: space-between;
  align-items: flex-start;
  gap: 10px;
}

.card-header h3 {
  margin: 0;
  font-size: 1.3em;
  flex: 1;
}

.fecha {
  font-size: 0.85em;
  opacity: 0.9;
  white-space: nowrap;
}

.card-body {
  padding: 20px;
  flex: 1;
  display: flex;
  flex-direction: column;
  gap: 15px;
}

.descripcion {
  color: #666;
  font-size: 0.95em;
  line-height: 1.5;
  margin: 0;
}

.precios {
  display: flex;
  flex-direction: column;
  gap: 10px;
  padding: 15px;
  background: #f5f5f5;
  border-radius: 8px;
}

.precio-item {
  display: flex;
  justify-content: space-between;
  align-items: center;
}

.label {
  color: #666;
  font-weight: 600;
  font-size: 0.9em;
}

.valor {
  color: #333;
  font-weight: 700;
  font-size: 1.1em;
}

.valor.mayor {
  color: #28a745;
}

.estadisticas {
  display: grid;
  grid-template-columns: 1fr 1fr;
  gap: 15px;
}

.stat {
  background: #f0f0f0;
  padding: 12px;
  border-radius: 8px;
  text-align: center;
}

.stat.ganador {
  background: #fff3cd;
}

.cantidad,
.dni {
  display: block;
  font-weight: 700;
  font-size: 1.3em;
  color: #333;
}

.stat.ganador .dni {
  color: #ff6b6b;
}

.etiqueta {
  display: block;
  font-size: 0.75em;
  color: #999;
  margin-top: 5px;
  text-transform: uppercase;
}

.card-footer {
  padding: 15px 20px;
  border-top: 1px solid #f0f0f0;
}

.btn-ver {
  width: 100%;
  padding: 10px;
  background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
  color: white;
  border: none;
  border-radius: 6px;
  font-weight: 600;
  cursor: pointer;
  transition: all 0.3s ease;
}

.btn-ver:hover {
  transform: scale(1.02);
  box-shadow: 0 4px 12px rgba(102, 126, 234, 0.3);
}

@media (max-width: 1024px) {
  .subastas-grid {
    grid-template-columns: repeat(auto-fill, minmax(300px, 1fr));
  }
}

@media (max-width: 768px) {
  .subastas-grid {
    grid-template-columns: 1fr;
  }

  .card-header {
    flex-direction: column;
  }

  .fecha {
    align-self: flex-start;
  }
}
</style>
