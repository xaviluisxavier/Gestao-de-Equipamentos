# Plataforma Web para Partilha de Equipamentos

Projeto desenvolvido no âmbito da unidade curricular de **Programação Web** (Licenciatura em Informática — 3.º Ano, Ano Letivo 2026/2027).

A aplicação centraliza a gestão, reserva e empréstimo de equipamentos físicos, substituindo registos manuais por uma plataforma web com controlo de acessos por perfil (Administrador e Utilizador Comum), dashboard analítica e API RESTful.

---

## Membros do Grupo e Contribuições (Grupo 11)

A gestão de tarefas foi organizada de forma colaborativa, assegurando que cada elemento implementou de ponta a ponta (Base de Dados, Interface Web e API RESTful CRUD):

* **Luís Pacheco (2024114400)**
  * **Recurso Principal:** `Equipments` (Migration, Model `Equipment`, `EquipmentController` Web com CRUD e pesquisa, e API RESTful CRUD `/api/equipments`).
  * **Outras Contribuições:** Arquitetura inicial da base de dados e relações Eloquent, estrutura base das Reservas (`Reservation`) e exportação de relatórios em PDF.

* **Miguel Medeiros (2024109933)**
  * **Recurso Principal:** `Loans` (Migration, Model `Loan`, `LoanController` Web com gestão de levantamentos/devoluções, e API RESTful CRUD `/api/loans`).
  * **Outras Contribuições:** Fluxo de aprovação de reservas (`ReservationController`), interface responsiva com Bootstrap 5, autenticação e controlo de acessos (`Middleware admin`), Factories/Seeders, `DashboardController` com gráficos dinâmicos (Chart.js) e notificações por e-mail.

---

## Funcionalidades Principais

* **Autenticação e Controlo de Acessos:** Perfis distintos para Utilizadores Comuns e Administradores (protegidos por middleware).
* **Catálogo e Pesquisa de Equipamentos:** Consulta de disponibilidade em tempo real (`Disponível`, `Reservado`, `Emprestado`, `Indisponível`) com filtros e barra de pesquisa.
* **Gestão de Reservas e Empréstimos:** Pedido de reservas online pelos utilizadores e validação de levantamentos e devoluções presenciais pela Administração.
* **Dashboard Administrativa:** Métricas gerais e gráfico mensal de empréstimos gerado dinamicamente com **Chart.js**.
* **Exportação e Notificações:** Geração de relatórios de histórico de empréstimos em **PDF** e envio automático de notificações por **e-mail**.
* **API RESTful:** Endpoints JSON com operações CRUD completas para integração externa (`/api/equipments` e `/api/loans`).

---

## Tecnologias Utilizadas

* **Backend:** PHP 8+ e Laravel (Arquitetura MVC, Eloquent ORM, Migrations, Factories & Seeders)
* **Base de Dados:** MySQL
* **Frontend:** Blade Templates, Bootstrap 5 (layout responsivo) e Chart.js
* **Gestão de Projeto:** Trello - https://trello.com/b/qDIwasoY/pw-gestao-de-equipamentos

---
