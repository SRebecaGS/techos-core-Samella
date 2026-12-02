const express = require('express');
const router = express.Router();
const AuthController = require('../controllers/AuthController');
const OrdemServicoDbController = require('../controllers/OrdemServicoDbController');
const autenticarToken = require('../middlewares/authMiddleware');

router.post('/auth/login', AuthController.login);

router.get('/ordens', autenticarToken, OrdemServicoDbController.listar);
router.post('/ordens', autenticarToken, OrdemServicoDbController.criar);
router.patch('/ordens/:id/status', autenticarToken, OrdemServicoDbController.atualizarStatus);

module.exports = router;
