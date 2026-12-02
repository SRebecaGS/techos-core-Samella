const express = require('express');
const router = express.Router();
const AuthController = require('../controllers/AuthController');
const OrdemServicoController = require('../controllers/OrdemServicoController');
const autenticarToken = require('../middlewares/authMiddleware');

router.post('/auth/login', AuthController.login);

router.get('/ordens', autenticarToken, OrdemServicoController.listar);
router.post('/ordens', autenticarToken, OrdemServicoController.criar);
router.patch('/ordens/:id/status', autenticarToken, OrdemServicoController.atualizarStatus);

module.exports = router;
