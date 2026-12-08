import express from 'express';
import { login, Register_User } from '../controllers/authController.js';

const router = express.Router();

router.post('/register', Register_User);
router.post('/login', login);

export default router;
