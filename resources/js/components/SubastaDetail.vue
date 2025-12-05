<template>
  <div class="subasta-detail">
    <button @click="$emit('close')" class="btn-cerrar">✕ Cerrar</button>

    <div v-if="loading" class="loading">
      Cargando detalles...
    </div>

    <template v-else-if="subasta">
      <div class="detalle-header">
        <h2>{{ subasta.nombre_vendedor }}</h2>
        <span class="badge-ofertas">{{ subasta.cantidad_ofertas }} ofertas</span>
      </div>

      <div class="detalle-contenido">
        <div class="seccion-info">
          <h3>Información de la Subasta</h3>
          <div class="info-grid">
            <div class="info-item">
              <span class="etiqueta">Descripción:</span>
              <p>{{ subasta.descripcion }}</p>
            </div>
            <div class="info-item">
              <span class="etiqueta">Fecha de Realización:</span>
              <p>{{ formatearFecha(subasta.fecha_realizacion) }}</p>
            </div>
            <div class="info-item">
              <span class="etiqueta">Precio Inicial:</span>
              <p class="precio">${{ formatearNumero(subasta.precio_inicial) }}</p>
            </div>
            <div class="info-item">
              <span class="etiqueta">Oferta Máxima:</span>
              <p class="precio mayor">${{ formatearNumero(subasta.oferta_maxima) }}</p>
            </div>
          </div>

          <div v-if="subasta.ganador" class="ganador-info">
            <h4>🏆 Ganador</h4>
            <div class="ganador-detalles">
              <p><strong>DNI:</strong> {{ mascararDNI(subasta.ganador.dni) }}</p>
              <p><strong>Oferta:</strong> ${{ formatearNumero(subasta.ganador.monto) }}</p>
              <p><strong>Fecha:</strong> {{ formatearFecha(subasta.ganador.creado_en) }}</p>
            </div>
          </div>
        </div>

        <div class="seccion-ofertas">
          <div class="ofertas-header">
            <h3>Realizar Oferta</h3>
            <p class="oferta-minima">Oferta mínima: <strong>${{ formatearNumero(subasta.oferta_maxima + 0.01) }}</strong></p>
          </div>

          <form @submit.prevent="crearOferta" class="form-oferta">
            <div class="form-group">
              <label for="dni">DNI</label>
              <input
                id="dni"
                v-model="formularioOferta.dni"
                type="text"
                placeholder="Ej: 12345678"
                required
              />
            </div>

            <div class="form-group">
              <label for="monto">Monto ($)</label>
              <input
                id="monto"
                v-model.number="formularioOferta.monto"
                type="number"
                step="0.01"
                :min="subasta.oferta_maxima + 0.01"
                placeholder="0.00"
                required
              />
            </div>

            <button type="submit" class="btn-enviar" :disabled="loadingOferta">
              {{ loadingOferta ? 'Enviando...' : 'Enviar Oferta' }}
            </button>

            <div v-if="mensajeOferta" :class="['mensaje', tipoMensaje]">
              {{ mensajeOferta }}
            </div>
          </form>

          <div class="ofertas-listado">
            <h3>Historial de Ofertas</h3>
            
            <div v-if="ofertas.length === 0" class="sin-ofertas">
              No hay ofertas aún
            </div>

            <div v-else class="ofertas-tabla">
              <div class="tabla-encabezado">
                <div class="col-dni">DNI</div>
                <div class="col-monto">Monto</div>
                <div class="col-fecha">Fecha</div>
              </div>
              <div
                v-for="oferta in ofertas"
                :key="oferta.id"
                class="tabla-fila"
                :class="{ 'fila-ganadora': isOfertaGanadora(oferta) }"
              >
                <div class="col-dni">{{ mascararDNI(oferta.dni) }}</div>
                <div class="col-monto">${{ formatearNumero(oferta.monto) }}</div>
                <div class="col-fecha">{{ formatearFecha(oferta.created_at) }}</div>
              </div>
            </div>
          </div>
        </div>
      </div>
    </template>
  </div>
</template>

<script>
import { ref, onMounted } from 'vue'

export default {
  props: {
    subastaId: {
      type: Number,
      required: true,
    },
  },
  emits: ['close', 'ofertas-updated'],
  setup(props, { emit }) {
    const subasta = ref(null)
    const ofertas = ref([])
    const loading = ref(false)
    const loadingOferta = ref(false)
    const formularioOferta = ref({
      dni: '',
      monto: null,
    })
    const mensajeOferta = ref('')
    const tipoMensaje = ref('')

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

    const cargarDetalles = async () => {
      loading.value = true
      try {
        const responseSubasta = await fetch(`/api/subastas/${props.subastaId}`)
        subasta.value = await responseSubasta.json()

        const responseOfertas = await fetch(`/api/subastas/${props.subastaId}/ofertas`)
        ofertas.value = await responseOfertas.json()
      } catch (error) {
        console.error('Error al cargar detalles:', error)
      } finally {
        loading.value = false
      }
    }

    const crearOferta = async () => {
      loadingOferta.value = true
      mensajeOferta.value = ''

      try {
        const response = await fetch(`/api/subastas/${props.subastaId}/ofertas`, {
          method: 'POST',
          headers: {
            'Content-Type': 'application/json',
            'Accept': 'application/json',
          },
          body: JSON.stringify(formularioOferta.value),
        })

        const data = await response.json()

        if (!response.ok) {
          throw new Error(data.error || 'Error al crear la oferta')
        }

        mensajeOferta.value = data.message
        tipoMensaje.value = 'exito'

        formularioOferta.value = {
          dni: '',
          monto: null,
        }

        await cargarDetalles()
        emit('ofertas-updated')

        setTimeout(() => {
          mensajeOferta.value = ''
        }, 3000)
      } catch (error) {
        mensajeOferta.value = error.message
        tipoMensaje.value = 'error'
      } finally {
        loadingOferta.value = false
      }
    }

    const isOfertaGanadora = (oferta) => {
      return subasta.value?.ganador && oferta.monto === subasta.value.ganador.monto
    }

    onMounted(() => {
      cargarDetalles()
    })

    return {
      subasta,
      ofertas,
      loading,
      loadingOferta,
      formularioOferta,
      mensajeOferta,
      tipoMensaje,
      formatearFecha,
      formatearNumero,
      mascararDNI,
      crearOferta,
      isOfertaGanadora,
    }
  }
}
</script>

<style scoped>
.subasta-detail {
  position: relative;
}

.btn-cerrar {
  position: absolute;
  top: -50px;
  right: 0;
  background: rgba(255, 255, 255, 0.9);
  border: none;
  padding: 10px 15px;
  border-radius: 8px;
  cursor: pointer;
  font-weight: 600;
  transition: all 0.3s ease;
}

.btn-cerrar:hover {
  background: white;
  box-shadow: 0 2px 8px rgba(0, 0, 0, 0.1);
}

.loading {
  text-align: center;
  padding: 40px;
  color: #999;
}

.detalle-header {
  display: flex;
  justify-content: space-between;
  align-items: center;
  margin-bottom: 30px;
  padding-bottom: 20px;
  border-bottom: 2px solid #eee;
}

.detalle-header h2 {
  margin: 0;
  color: #333;
  flex: 1;
}

.badge-ofertas {
  background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
  color: white;
  padding: 8px 16px;
  border-radius: 20px;
  font-weight: 600;
  font-size: 0.9em;
}

.detalle-contenido {
  display: grid;
  grid-template-columns: 1fr 1fr;
  gap: 30px;
}

.seccion-info,
.seccion-ofertas {
  display: flex;
  flex-direction: column;
  gap: 20px;
}

h3 {
  color: #333;
  margin: 0 0 15px 0;
  font-size: 1.3em;
}

.info-grid {
  display: flex;
  flex-direction: column;
  gap: 15px;
}

.info-item {
  background: #f9f9f9;
  padding: 15px;
  border-radius: 8px;
  border-left: 4px solid #667eea;
}

.info-item .etiqueta {
  display: block;
  color: #666;
  font-weight: 600;
  font-size: 0.9em;
  margin-bottom: 5px;
}

.info-item p {
  margin: 0;
  color: #333;
  line-height: 1.5;
}

.precio {
  font-size: 1.3em;
  font-weight: 700;
  color: #667eea;
}

.precio.mayor {
  color: #28a745;
}

.ganador-info {
  background: #fff3cd;
  padding: 20px;
  border-radius: 8px;
  border: 2px solid #ffc107;
}

.ganador-info h4 {
  margin: 0 0 15px 0;
  color: #333;
}

.ganador-detalles {
  display: flex;
  flex-direction: column;
  gap: 10px;
}

.ganador-detalles p {
  margin: 0;
  color: #555;
}

.ofertas-header {
  display: flex;
  justify-content: space-between;
  align-items: center;
  flex-wrap: wrap;
  gap: 10px;
}

.oferta-minima {
  background: #e7f3ff;
  padding: 8px 12px;
  border-radius: 6px;
  color: #0056b3;
  font-size: 0.9em;
  margin: 0;
}

.form-oferta {
  display: flex;
  flex-direction: column;
  gap: 15px;
  background: #f9f9f9;
  padding: 20px;
  border-radius: 8px;
  margin-bottom: 20px;
}

.form-group {
  display: flex;
  flex-direction: column;
  gap: 8px;
}

.form-group label {
  color: #555;
  font-weight: 600;
  font-size: 0.95em;
}

.form-group input {
  padding: 10px 12px;
  border: 2px solid #e0e0e0;
  border-radius: 6px;
  font-size: 0.95em;
  transition: border-color 0.3s ease;
}

.form-group input:focus {
  outline: none;
  border-color: #667eea;
}

.btn-enviar {
  padding: 12px 20px;
  background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
  color: white;
  border: none;
  border-radius: 6px;
  font-weight: 600;
  cursor: pointer;
  transition: all 0.3s ease;
}

.btn-enviar:hover:not(:disabled) {
  transform: scale(1.02);
  box-shadow: 0 4px 12px rgba(102, 126, 234, 0.3);
}

.btn-enviar:disabled {
  opacity: 0.6;
  cursor: not-allowed;
}

.mensaje {
  padding: 12px;
  border-radius: 6px;
  text-align: center;
  font-weight: 600;
  font-size: 0.95em;
}

.mensaje.exito {
  background: #d4edda;
  color: #155724;
  border: 1px solid #c3e6cb;
}

.mensaje.error {
  background: #f8d7da;
  color: #721c24;
  border: 1px solid #f5c6cb;
}

.ofertas-listado {
  display: flex;
  flex-direction: column;
  gap: 15px;
}

.sin-ofertas {
  text-align: center;
  color: #999;
  padding: 20px;
}

.ofertas-tabla {
  border: 1px solid #e0e0e0;
  border-radius: 8px;
  overflow: hidden;
}

.tabla-encabezado {
  display: grid;
  grid-template-columns: 1fr 1fr 1fr;
  background: #f5f5f5;
  padding: 12px;
  font-weight: 600;
  color: #555;
  font-size: 0.9em;
  border-bottom: 1px solid #e0e0e0;
}

.tabla-fila {
  display: grid;
  grid-template-columns: 1fr 1fr 1fr;
  padding: 12px;
  border-bottom: 1px solid #f0f0f0;
  color: #333;
  transition: background 0.3s ease;
}

.tabla-fila:hover {
  background: #f9f9f9;
}

.tabla-fila.fila-ganadora {
  background: #fff8e1;
  border-left: 4px solid #ffc107;
}

.tabla-fila:last-child {
  border-bottom: none;
}

.col-dni,
.col-monto,
.col-fecha {
  display: flex;
  align-items: center;
}

@media (max-width: 1024px) {
  .detalle-contenido {
    grid-template-columns: 1fr;
  }
}

@media (max-width: 768px) {
  .tabla-encabezado,
  .tabla-fila {
    grid-template-columns: 1fr;
    gap: 8px;
  }

  .col-dni::before,
  .col-monto::before,
  .col-fecha::before {
    content: attr(data-label);
    font-weight: 600;
    width: 100px;
  }
}
</style>
