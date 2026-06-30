const IDP_AUTHORIZE_URL = 'https://idp.example.com/oauth/authorize'; // 身份提供者授權端點
const CLIENT_ID = 'your_client_id_from_idp'; // 在 IdP 註冊的 Client ID
const REDIRECT_URI = 'http://localhost:8080/callback.html'; // 應用程式的回呼網址
const SCOPE = 'openid profile email'; // 請求的權限範圍

// --- PKCE 輔助函數 (為簡化示範，使用簡單的 Base64 實現 State) ---
// 實際專案應使用一個安全的 OIDC/OAuth 函式庫來生成 Code Verifier 和 Code Challenge
function base64UrlEncode(str) {
    return btoa(str).replace(/\+/g, '-').replace(/\//g, '_').replace(/=/g, '');
}
function generateRandomString(length) {
    const array = new Uint8Array(length);
    window.crypto.getRandomValues(array);
    return Array.from(array, byte => ('0' + byte.toString(16)).slice(-2)).join('');
}

// 核心 SSO 發起函數
function initiateSSO() {
    // 1. 生成 PKCE 參數 (Code Verifier) 和 State
    // 在真實應用中，Code Verifier 和 State 應儲存在 Session Storage 中
    const codeVerifier = generateRandomString(43); 
    const state = generateRandomString(16);

    // 儲存狀態，以便在回呼時驗證
    sessionStorage.setItem('oauth_state', state);
    sessionStorage.setItem('code_verifier', codeVerifier);

    // 2. 生成 Code Challenge (這裡僅為簡單示範，真實流程需 SHA256)
    // 警告：這裡簡化了 S256 挑戰生成步驟，實際流程中必須是安全的 SHA256 轉換
    const codeChallenge = base64UrlEncode(codeVerifier); // 簡化處理

    // 3. 建構授權 URL 並重新導向
    const authUrl = `${IDP_AUTHORIZE_URL}?` +
        `client_id=${CLIENT_ID}&` +
        `redirect_uri=${encodeURIComponent(REDIRECT_URI)}&` +
        `response_type=code&` +
        `scope=${encodeURIComponent(SCOPE)}&` +
        `state=${state}&` +
        `code_challenge=${codeChallenge}&` +
        `code_challenge_method=S256`; // 指定 PKCE 方法

    console.log('重新導向到 IdP 進行 SSO 登入...');
    window.location.href = authUrl;
}

// 模擬檢查後端設定的 Cookie/Token (在回呼成功後使用)
function checkToken() {
    const userToken = localStorage.getItem('app_session_token');
    if (userToken) {
        document.getElementById('status').innerText = `已登入！Session Token: ${userToken.substring(0, 15)}...`;
    } else {
        document.getElementById('status').innerText = '未登入或 Session 已過期。';
    }
}
