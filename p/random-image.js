const images = [
    "/article/正論台語文.png",
    "/article/用手食物件無清氣.png",
    "/article/昨昏、昨日.png",
    "/article/面子工程富士坑.png",
    "/article/單一登入.png",
    "/article/褒哥.png",
    "/article/bokennlang.png",
    "/article/algorithm.png",
    "/article/動物農莊看伊朗.png",
    "/article/觀念毋通走鐘.png",
    "/article/toodau.png",
    "/article/suibaiding.png",
    "/article/文字資訊化.png",
    "/article/歪膏揤斜.png",
    "/article/通知家長.png",
    "/article/zitsiam.png",
    "/article/sindailonochu.png",
    "/article/kongitkgi.png",
    "/article/gookgai.png",
];
const n = Math.floor(Math.random()*images.length);
document.getElementById("randomImage").src = images[n];