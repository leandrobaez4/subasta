<template>
  <div class="form-container">
    <h2>Crear Nueva Subasta</h2>
    
    <form @submit.prevent="crearSubasta" class="form">
      <div class="form-group">
        <label for="nombre_vendedor">Nombre del Vendedor</label>
        <input
          id="nombre_vendedor"
          v-model="formulario.nombre_vendedor"
          type="text"
          placeholder="Ej: Juan García"
          required
        />
      </div>

      <div class="form-group">
        <label for="descripcion">Descripción</label>
        <textarea
          id="descripcion"
          v-model="formulario.descripcion"
          placeholder="Describa el artículo o producto"
          required
          rows="4"
        ></textarea>
      </div>

      <div class="form-row">
        <div class="form-group">
          <label for="precio_inicial">Precio Inicial ($)</label>
          <input
            id="precio_inicial"
            v-model.number="formulario.precio_inicial"
            type="number"
            step="0.01"
            min="0.01"
            placeholder="100.00"
            required
          />
        </div>

        <div class="form-group">
          <label for="fecha_realizacion">Fecha de Realización</label>
          <input
            id="fecha_realizacion"
            v-model="formulario.fecha_realizacion"
            type="datetime-local"
            required
          />
        </div>
      </div>

      <button type="submit" class="btn-primary" :disabled="loading">
        {{ loading ? 'Creando...' : 'Crear Subasta' }}
      </button>

      <div v-if="mensaje" :class="['mensaje', tipoMensaje]">
        {{ mensaje }}
      </div>
    </form>
  </div>
</template>

<script>
import { ref } from 'vue'

export default {
  emits: ['subasta-created'],
  setup(props, { emit }) {
    const formulario = ref({
      nombre_vendedor: '',
      descripcion: '',
      precio_inicial: null,
      fecha_realizacion: '',
    })
    const loading = ref(false)
    const mensaje = ref('')
    const tipoMensaje = ref('')

    const crearSubasta = async () => {
      loading.value = true
      mensaje.value = ''

      try {
        const response = await fetch('/api/subastas', {
          method: 'POST',
          headers: {
            'Content-Type': 'application/json',
            'Accept': 'application/json',
          },
          body: JSON.stringify(formulario.value),
        })

        const data = await response.json()

        if (!response.ok) {
          throw new Error(data.message || 'Error al crear la subasta')
        }

        mensaje.value = data.message
        tipoMensaje.value = 'exito'

        formulario.value = {
          nombre_vendedor: '',
          descripcion: '',
          precio_inicial: null,
          fecha_realizacion: '',
        }

        emit('subasta-created')

        setTimeout(() => {
          mensaje.value = ''
        }, 3000)
      } catch (error) {
        mensaje.value = error.message
        tipoMensaje.value = 'error'
      } finally {
        loading.value = false
      }
    }

    return {
      formulario,
      loading,
      mensaje,
      tipoMensaje,
      crearSubasta,
    }
  }
}
</script>

<style scoped>
.form-container {
  max-width: 600px;
  margin: 0 auto;
}

.form-container h2 {
  color: #333;
  margin-bottom: 30px;
  text-align: center;
  font-size: 1.8em;
}

.form {
  display: flex;
  flex-direction: column;
  gap: 20px;
}

.form-row {
  display: grid;
  grid-template-columns: 1fr 1fr;
  gap: 20px;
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

.form-group input,
.form-group textarea {
  padding: 12px 15px;
  border: 2px solid #e0e0e0;
  border-radius: 8px;
  font-size: 1em;
  font-family: inherit;
  transition: border-color 0.3s ease;
}

.form-group input:focus,
.form-group textarea:focus {
  outline: none;
  border-color: #667eea;
}

.btn-primary {
  padding: 14px 30px;
  background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
  color: white;
  border: none;
  border-radius: 8px;
  font-size: 1.1em;
  font-weight: 600;
  cursor: pointer;
  transition: all 0.3s ease;
  margin-top: 10px;
}

.btn-primary:hover:not(:disabled) {
  transform: translateY(-2px);
  box-shadow: 0 5px 15px rgba(102, 126, 234, 0.4);
}

.btn-primary:disabled {
  opacity: 0.6;
  cursor: not-allowed;
}

.mensaje {
  padding: 15px;
  border-radius: 8px;
  text-align: center;
  font-weight: 600;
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

@media (max-width: 768px) {
  .form-row {
    grid-template-columns: 1fr;
  }
}
</style>
