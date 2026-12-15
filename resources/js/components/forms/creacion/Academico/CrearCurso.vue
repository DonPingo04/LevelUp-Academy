<script setup>
import { ref, computed, onMounted } from 'vue';
import api from '../../../../api/axios';
import { useRouter } from 'vue-router';

const nombre = ref('');

</script>

<template>
    <form action="" method="post" class="formulario">
        <div class="form-group">
            
        </div>

        <div class="form-group">
            
        </div>

        <div class="form-group">

        </div>

        <div class="form-group">
            
        </div>

        <input type="submit" value="Crear curso" class="btn btn-primary">
        <input type="reset" value="Cancelar" class="btn btn-secundary">
    </form>
</template>