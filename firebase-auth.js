import { initializeApp } from 'https://www.gstatic.com/firebasejs/11.10.0/firebase-app.js';
import {
  getAuth, setPersistence, inMemoryPersistence,
  signInWithEmailAndPassword, createUserWithEmailAndPassword,
  GoogleAuthProvider, signInWithPopup, sendPasswordResetEmail, signOut
} from 'https://www.gstatic.com/firebasejs/11.10.0/firebase-auth.js';
import { firebaseConfig } from './firebase-config.php';

const auth = getAuth(initializeApp(firebaseConfig));
const english = document.documentElement.lang === 'en';
auth.languageCode = english ? 'en' : 'pt-BR';
const localized = (pt, en) => english ? en : pt;
const page = document.body.dataset.authPage;
const form = document.querySelector('form.auth-form');
const message = document.querySelector('#firebase-message');
const button = form?.querySelector('button[type="submit"]');

function show(text, success = false) {
  message.textContent = text;
  message.className = 'alert ' + (success ? 'success' : 'error');
  message.hidden = false;
}

async function openPhpSession(user, profile = {}) {
  const response = await fetch('firebase-session.php', {
    method: 'POST',
    headers: { 'Content-Type': 'application/json' },
    credentials: 'same-origin',
    body: JSON.stringify({
      idToken: await user.getIdToken(),
      csrf: document.querySelector('meta[name="auth-csrf"]').content,
      profile,
      registration: page === 'register'
    })
  });
  const result = await response.json();
  if (!response.ok || !result.ok) throw new Error(result.error || localized("Não foi possível entrar.", "Unable to sign in."));
  window.location.assign('dashboard.php');
}

function friendlyError(error) {
  switch (error.code) {
    case 'auth/email-already-in-use': return localized("Este e-mail já está cadastrado no Firebase.", "This email is already registered.");
    case 'auth/invalid-email': return localized("Informe um e-mail válido.", "Enter a valid email address.");
    case 'auth/weak-password': return localized("Escolha uma senha mais forte.", "Choose a stronger password.");
    case 'auth/invalid-credential': return localized("E-mail ou senha incorretos. Se sua conta é antiga, use o acesso anterior.", "Incorrect email or password. For an older account, try your previous sign-in method.");
    case 'auth/popup-closed-by-user': return localized("A janela do Google foi fechada.", "The Google sign-in window was closed.");
    case 'auth/unauthorized-domain': return localized("Adicione este domínio aos domínios autorizados no Firebase.", "Add this domain to Firebase authorized domains.");
    default: return error.message || localized("Não foi possível continuar.", "Unable to continue.");
  }
}

if (page && form) {
  if (!firebaseConfig.apiKey || !firebaseConfig.authDomain || !firebaseConfig.projectId || !firebaseConfig.appId) {
    show(localized("Configure as variáveis FIREBASE_WEB_* no servidor antes de usar o Firebase.", "Configure FIREBASE_WEB_* server variables before using Firebase."));
  }

  form.addEventListener('submit', async (event) => {
    if (page === 'login' && new URLSearchParams(location.search).has('legacy')) return;
    event.preventDefault();
    button.disabled = true;
    try {
      const data = new FormData(form);
      const email = String(data.get('email') || '').trim();
      if (page === 'reset') {
        await sendPasswordResetEmail(auth, email);
        show(localized("Se o e-mail estiver no Firebase, você receberá um link de redefinição.", "If the email is registered, you will receive a password reset link."), true);
      } else if (page === 'register') {
        if (!form.checkValidity()) { form.reportValidity(); throw new Error(localized("Preencha os campos obrigatórios do cadastro.", "Please complete all required fields.")); }
        if (data.get('password') !== data.get('confirm')) throw new Error(localized("As senhas não coincidem.", "Passwords do not match."));
        if (!data.get('aceite_termos')) throw new Error(localized("Aceite os termos para criar a conta.", "Accept the terms to create an account."));
        await setPersistence(auth, inMemoryPersistence);
        const credential = await createUserWithEmailAndPassword(auth, email, String(data.get('password')));
        await openPhpSession(credential.user, {
          name: String(data.get('name') || ''),
          hair_type: String(data.get('hair_type') || ''),
          curl_pattern: String(data.get('curl_pattern') || ''),
          needs: data.getAll('needs[]')
        });
      } else {
        await setPersistence(auth, inMemoryPersistence);
        const credential = await signInWithEmailAndPassword(auth, email, String(data.get('password')));
        await openPhpSession(credential.user);
      }
    } catch (error) {
      show(friendlyError(error));
      if (page !== 'reset') await signOut(auth).catch(() => {});
    } finally {
      button.disabled = false;
    }
  });

  const google = document.querySelector('#google-login');
  google?.addEventListener('click', async () => {
    if (page === 'register' && !form.querySelector('[name="curl_pattern"]').value) {
      form.querySelector('[name="curl_pattern"]').reportValidity();
      show(localized("Escolha a curvatura do seu cabelo antes de continuar com Google.", "Choose your curl pattern before continuing with Google."));
      return;
    }
    if (page === 'register' && !form.querySelector('[name="aceite_termos"]').checked) {
      show(localized("Aceite os termos para criar a conta.", "Accept the terms to create an account."));
      return;
    }
    google.disabled = true;
    try {
      await setPersistence(auth, inMemoryPersistence);
      const credential = await signInWithPopup(auth, new GoogleAuthProvider());
      await openPhpSession(credential.user, page === 'register' ? {
        name: String(new FormData(form).get('name') || credential.user.displayName || ''),
        hair_type: String(new FormData(form).get('hair_type') || ''),
        curl_pattern: String(new FormData(form).get('curl_pattern') || ''),
        needs: new FormData(form).getAll('needs[]')
      } : {});
    } catch (error) {
      show(friendlyError(error));
      await signOut(auth).catch(() => {});
    } finally {
      google.disabled = false;
    }
  });
}
