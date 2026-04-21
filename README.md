# MK-Clinical (Marakame)
## Sistema Integral de Gestión Clínica y Administrativa

**Instituto Marakame** — Clínica de Salud Integral  
Stack: Laravel 10 · MariaDB · Bootstrap 5 · Chart.js  
Normas: NOM-028-SSA2, NOM-031-SSA3, NOM-004-SSA3

---

### Requisitos del Sistema

| Componente | Versión Mínima |
|---|---|
| PHP | 8.1+ |
| Composer | 2.5+ |
| MariaDB | 10.6+ |
| Node.js | 18 LTS |
| Laravel | 10.x |

### Hardware Mínimo (Desarrollo)
- Procesador: Intel i3 (6th gen+)
- RAM: 8 GB
- Disco: 20 GB libres
- Red: LAN local para desarrollo compartido

---

### Instalación

```bash
## 1. Clonar repositorio
git clone <repo-url> marakame
cd marakame

## 2. Instalar dependencias
composer install
npm install

## 3. Configurar entorno
cp .env.example .env
php artisan key:generate

## 4. Configurar base de datos (SkySQL con SSL)
Editar el archivo .env y colocar lo siguiente:

DB_CONNECTION=mysql
DB_HOST=serverless-eu-west-2.sysp0000.db1.skysql.com
DB_PORT=4008
DB_DATABASE=mk_clinical
DB_USERNAME=dbpwf17437102
DB_PASSWORD=EkapS/.N3Q9XaXOi5TVKdM

MYSQL_ATTR_SSL_CA=storage/certs/globalsignrootca.pem

# IMPORTANTE:
# Tener el archivo globalsignrootca.pem en:
# storage/certs/globalsignrootca.pem

## 5.Instala la extensión pdo_mysql:

En Windows, abre tu archivo php.ini y descomenta (quita el ;) la línea:
extension=pdo_mysql

Guarda el archivo y reinicia tu servidor web o consola.
Verifica que esté habilitada:

Ejecuta en consola:
php -m
y asegúrate de ver pdo_mysql en la lista.

## 6. Crear enlace simbólico
php artisan storage:link

## 7. Compilar frontend
npm run dev

## 8. Levantar servidor
php artisan serve

# Abrir en navegador:
http://127.0.0.1:8000
```

### Estructura de Módulos

| Módulo | Pantallas | Prioridad |
|---|---|---|
| Auth + RBAC | Login, Gestión Usuarios | Tier-1 (Sprint 1) |
| Admisiones | Dashboard, Lead, Citas, Ingreso, Egreso, Facturación | Tier-1 (Sprint 1-2) |
| Médico | Signos Vitales, Valoración, Medicamentos, Evaluación | Tier-1 (Sprint 2) |
| Clínico | Expediente 360, Terapia, Plan Tratamiento, Bitácora | Tier-1 (Sprint 2-3) |
| Finanzas | Recibos, CFDI, Nómina, Conciliación, Depreciación | Tier-2 (Sprint 3-4) |
| Almacén | Inventario, Requisiciones, OC, Entradas | Tier-2 (Sprint 4-5) |
| Jurídica | Convenios, Bóveda Legal | Tier-3 (Sprint 5) |
| Dirección | BI Dashboard, Gestión Usuarios | Tier-3 (Sprint 5-6) |
| Docs Clínicos | Historia, Enfermería, Evolución, Nutrición, Labs | Tier-2 (Sprint 3-5) |

### Equipo (3 Células)

| Célula | Integrantes | Responsabilidad |
|---|---|---|
| Frontend | 2 | Migración HTML→Blade, CSS, Chart.js |
| Backend | 2 | Models, Controllers, Migrations, Auth, API |
| QA/Admin | 1 | Seeders, Testing, Deploy, DB, Docs |

### Convención de Branches

```
main              ← producción
├── develop       ← integración
│   ├── feat/admissions-crud
│   ├── feat/auth-rbac
│   ├── feat/medical-vitals
│   └── fix/sidebar-duplicate
```

### Licencia
Uso interno — Instituto Marakame © 2026
