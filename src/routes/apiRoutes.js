const express = require('express');
const router = express.Router();
const AuthController = require('../controllers/AuthController');
<<<<<<< HEAD
const OrdemServicoDbController = require('../controllers/OrdemServicoDbController');
=======
const OrdemServicoController = require('../controllers/OrdemServicoController');
>>>>>>> feature/api-rest-frontend
const autenticarToken = require('../middlewares/authMiddleware');

router.post('/auth/login', AuthController.login);

<<<<<<< HEAD
router.get('/ordens', autenticarToken, OrdemServicoDbController.listar);
router.post('/ordens', autenticarToken, OrdemServicoDbController.criar);
router.patch('/ordens/:id/status', autenticarToken, OrdemServicoDbController.atualizarStatus);
=======
router.get('/ordens', autenticarToken, OrdemServicoController.listar);
router.post('/ordens', autenticarToken, OrdemServicoController.criar);
router.patch('/ordens/:id/status', autenticarToken, OrdemServicoController.atualizarStatus);
>>>>>>> feature/api-rest-frontend

module.exports = router;
