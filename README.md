# FutDataLab

<p align="center">
  <img src="./docs/assets/futdatalab-logo.png" alt="FutDataLab Logo" width="220">
</p>

## Descripción

FutDataLab es una aplicación web desarrollada como Trabajo de Fin de Grado (TFG) del ciclo superior de Desarrollo de Aplicaciones Web (DAW).

El proyecto está orientado al análisis de partidos de fútbol y a la visualización de estadísticas avanzadas de equipos y jugadores, ofreciendo una plataforma centrada en el análisis previo de encuentros y el apoyo a la toma de decisiones en entornos fantasy.



## Objetivos del proyecto

- Centralizar estadísticas futbolísticas en una única plataforma
- Mostrar análisis previos y datos de partidos
- Visualizar rendimiento de equipos y jugadores
- Implementar rankings estadísticos
- Gestionar partidos manualmente desde un panel administrador
- Desacoplar la aplicación de APIs externas mediante base de datos propia


## Tecnologías utilizadas

### Backend
- Laravel
- PHP
- MySQL

### Frontend
- React
- JavaScript
- Bootstrap
- CSS

### Herramientas
- Vite
- Git y GitHub
- Laragon



## Funcionalidades principales

### Zona pública
- Visualización de partidos próximos
- Visualización de partidos finalizados
- Detalle estadístico de encuentros
- Rankings de goleadores
- Rankings de asistentes
- Filtros por competición

### Panel administrador
- Inicio de sesión administrador
- Creación manual de partidos
- Gestión de encuentros futuros
- Filtrado dinámico por competición y temporada



## Arquitectura del proyecto

El proyecto utiliza una arquitectura desacoplada:

- Laravel actúa como backend y API REST
- React consume la API y gestiona la interfaz pública
- Blade se utiliza para la zona administrativa
- MySQL almacena toda la información procesada

La aplicación obtiene inicialmente los datos desde una API externa, pero posteriormente trabaja únicamente con datos almacenados en su propia base de datos.



## Estructura del proyecto


app/                → Backend Laravel
resources/js/       → Frontend React
resources/views/    → Vistas Blade administración
public/logos/       → Escudos y recursos visuales
docs/               → Documentación y memoria TFG

## Autor

Vicent Romero  
Trabajo de Fin de Grado - DAW  2025/2026
FutDataLab.