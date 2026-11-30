# 📱 Aplicativo Mobile – React Native

## 📌 Sobre o projeto

Aplicativo mobile desenvolvido utilizando React Native e Expo. O objetivo é permitir que os usuários realizem cadastro, login e autenticação, além de consumir uma API REST desenvolvida em Laravel para o gerenciamento do sistema de Controle de Chaves.

## 🎯 Objetivo do MVP

- Realizar cadastro de usuários.
- Efetuar login e autenticação.
- Armazenar o token de autenticação localmente.
- Manter a sessão do usuário.
- Consumir informações da API.
- Realizar operações de gerenciamento de dados.

## 🚀 Tecnologias utilizadas

- React Native
- Expo
- JavaScript
- Axios
- AsyncStorage
- React Navigation
- Laravel

## 📲 Funcionalidades

- Tela de Login.
- Tela de Cadastro.
- Validação dos dados dos usuários.
- Autenticação por token.
- Armazenamento de dados com AsyncStorage.
- Integração com API REST.
- Comunicação utilizando métodos GET, POST, PUT e DELETE.

## ⚙️ Como executar o projeto

### 1. Clonar o repositório

```bash
git clone https://github.com/guilhermedansousa123-lab/site-chaves.git
```

### 2. Acessar a pasta

```bash
cd site-chaves
```

### 3. Instalar as dependências

```bash
npm install
```

### 4. Iniciar o projeto

```bash
npx expo start
```

## 🔌 Integração com API

O aplicativo mobile realiza a comunicação com uma API REST desenvolvida em Laravel, responsável pela autenticação dos usuários e pelo gerenciamento das informações do sistema.

### Endpoints utilizados

- POST `/login` – Realizar login.
- POST `/register` – Cadastrar usuário.
- GET `/user` – Consultar usuário autenticado.

**Comunicação:** Axios.

**Armazenamento do token:** AsyncStorage.

## 📂 Estrutura do projeto

```text
src/
├── components/
├── screens/
├── services/
└── routes/
```

## 📄 Documentação do projeto

- 💻 **GitHub:** https://github.com/guilhermedansousa123-lab/site-chaves
- 📬 **API (Postman):** https://documenter.getpostman.com/view/58957387/2sBYHUReuC
- 🎨 **Protótipo (Figma):** https://www.figma.com/design/PbheVBCE5ZQGUVUFrkkpz2/Prot%C3%B3tipo---Controle-de-Chaves?node-id=0-1&p=f
- 📊 **Trello:** https://trello.com/invite/b/6ab11f6fb0adfc525cf1bd7c/ATTI331d18de1383
63d0b7176f3eb4b1b58f20A2D3F1

## 👨‍💻 Autor

**Guilherme Sousa**

Projeto desenvolvido para fins acadêmicos, com o objetivo de aplicar conhecimentos em desenvolvimento mobile, React Native e integração com APIs REST.