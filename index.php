<!DOCTYPE html>
<html>
<head>
  <title>音樂庫</title>
  <style>
    /* 歌曲名稱樣式 */
    .music-item span.music-title {
      font-size: 22px;
      color: #00334e;
      font-weight: bold;
      background-color: #dbebfa;
      padding: 5px;
      border-radius: 3px;
      display: inline-block;
      margin-bottom: 10px;
      cursor: pointer;
    }

    /* 基本样式 */
    body {
      font-family: Arial, sans-serif;
      background-color: #f8f9fa;
      text-align: center; 
      padding-top: 60px;
      padding-bottom: 120px;
      margin: 0;
    }

    /* 固定導航欄位样式 */
    .navbar {
      position: fixed;
      top: 0;
      width: 100%;
      background-color: #343a40;
      color: white;
      padding: 15px;
      z-index: 9999;
      text-align: center;
      box-sizing: border-box;
    }
    
    .navbar a {
      color: white;
      margin: 0 10px;
      text-decoration: none;
    }

    .navbar a:hover {
        text-decoration: underline;
    }

    /* 音樂類別樣式 */
    .music-category {
      display: flex;
      flex-wrap: wrap;
      justify-content: center;
    }

    /* 音樂項目樣式 */
    .music-item {
      width: calc(70% / 3 - 20px);
      min-width: 320px;
      margin: 10px;
      background-color: #004d73;
      border: 1px solid #ccc;
      border-radius: 5px;
      padding: 15px;
      white-space: normal;
      word-wrap: break-word;
      box-sizing: border-box;
    }
    
    /* 锚点修正避免第一個會被遮住XD */
    .anchor-fix {
      display: block;
      height: 70px;
      margin-top: -70px;
      visibility: hidden;
    }

    .loop-button {
      font-size: 20px;
      color: #00334e;
      background-color: #dbebfa;
      border-radius: 5px;
      padding: 10px 20px;
      border: none;
      cursor: pointer;
      margin-top: 10px;
    }

    .loop-button:hover {
       background-color: #0056b3;
       color: white;
    }

    .volume-bar {
      position: fixed;
      bottom: 0;
      width: 100%;
      background-color: #343a40;
      color: white;
      padding: 15px;
      text-align: center;
      z-index: 9999;
      box-sizing: border-box;
    }
    
    .volume-bar button {
        margin: 0 5px;
        padding: 8px 12px;
        cursor: pointer;
        border-radius: 4px;
        border: none;
        background-color: #f8f9fa;
        color: #343a40;
        font-weight: bold;
    }

    .volume-bar button:hover {
        background-color: #e2e6ea;
    }

    .volume-bar input[type="range"] {
        vertical-align: middle;
        margin: 0 10px;
    }

    .playing {
      border: 6px solid #FFC0CB;
    }

    .playing-yellow {
      background-color: yellow;
    }

    .category-wrapper {
      background-color: #c0c0c0;
      margin: 15px auto;
      padding: 20px;
      border-radius: 10px;
      width: 95%;
      max-width: 1400px;
    }
    
    .category-title {
        margin-top: 0;
        color: #333;
    }

    audio {
        width: 100%;
        margin-top: 10px;
    }
  </style>
</head>
<body>

<?php
$rootDir = 'mu';
$navbarHtml = '';
$contentHtml = '';
$audioId = 0;

if (is_dir($rootDir)) {
    $categories = array_diff(scandir($rootDir), array('..', '.'));
    $navLinks = [];
    
    foreach($categories as $category) {
        $categoryPath = $rootDir . '/' . $category;

        if (is_dir($categoryPath)) {
            $safeCategoryName = htmlspecialchars($category, ENT_QUOTES, 'UTF-8');
            $navLinks[] = '<a href="#' . $safeCategoryName . '">' . $safeCategoryName . '</a>';
            
            $contentHtml .= '<div class="category-wrapper">'; 
            $contentHtml .= '<div class="anchor-fix" id="' . $safeCategoryName . '"></div>'; 
            $contentHtml .= '<div>';  
            $contentHtml .= '<h2 class="category-title">' . $safeCategoryName . '</h2>';
            $contentHtml .= '<div class="music-category">';  

            $musicFiles = array_diff(scandir($categoryPath), array('..', '.'));
            foreach($musicFiles as $musicFile) {
                $musicFilePath = $categoryPath . '/' . $musicFile;

                if (is_file($musicFilePath)) {
                    $displayTitle = htmlspecialchars($musicFile, ENT_QUOTES, 'UTF-8');
                    // 直接使用原本的路徑組合方式，僅作基礎的 HTML 跳脫，避免伺服器找不到中文檔
                    $safeMusicUrl = htmlspecialchars($musicFilePath, ENT_QUOTES, 'UTF-8');
                    
                    $uniqueId = md5($category . $musicFile);
                    
                    // 移除 preload="none" 讓瀏覽器可以預載音效，並移除 type="audio/mpeg" 讓瀏覽器自動判斷格式，防止解碼發出雜音
                    $contentHtml .= "<div class=\"music-item audio-container\" id=\"container{$uniqueId}\">";
                    $contentHtml .= "<span class=\"music-title\" onclick=\"togglePlay('audio{$uniqueId}', 'container{$uniqueId}')\">{$displayTitle}</span><br>";
                    $contentHtml .= "<audio id=\"audio{$uniqueId}\" controls preload=\"auto\">";
                    $contentHtml .= "<source src=\"{$safeMusicUrl}\">"; 
                    $contentHtml .= "您的瀏覽器不支持音頻播放。";
                    $contentHtml .= "</audio>";
                    $contentHtml .= "<br><button class=\"loop-button\" id=\"button{$uniqueId}\" onclick=\"toggleLoop('audio{$uniqueId}', 'button{$uniqueId}')\">不循環</button>";
                    $contentHtml .= "</div>";

                    $audioId++;
                }
            }
            $contentHtml .= '</div>';  
            $contentHtml .= '</div>';  
            $contentHtml .= '</div>';  
        }
    }
    $navbarHtml = implode(' | ', $navLinks);
} else {
    $contentHtml = '<div style="margin-top: 100px; color: red;"><h3>錯誤：找不到音樂資料夾 (mu)</h3><p>請確認伺服器上存在 mu 目錄。</p></div>';
}
?>

<div class="navbar">
  <?php echo $navbarHtml; ?>
</div>

<div class="main-content">
    <?php echo $contentHtml; ?>
</div>

<div class="volume-bar">
  <button id="pause-all">停止所有</button>
  <input type="range" id="volume-control" min="0" max="100" value="100" title="總音量">
  <button id="set-volume-100">設置音量100%</button>
  <button id="set-volume-gradual">漸變音量至16%</button>
  <button id="set-volume-gradual-to-100">由漸變至 100%</button>
  <button id="set-volume-16">設置音量16%</button>
  <button id="fade-out-and-stop">>0% & stop</button>
</div>

<script>
document.addEventListener("DOMContentLoaded", function() {
  const audioElements = document.querySelectorAll("audio");
  const volumeControl = document.getElementById("volume-control");
  let fadeInterval; 
  
  audioElements.forEach(audio => {
    audio.volume = volumeControl.value / 100;

    audio.addEventListener('ended', function() {
      resetContainerStyle(audio);
    });
    
    audio.addEventListener("pause", function() {
      this.currentTime = 0;
      resetContainerStyle(audio);
    });
  });

  function resetContainerStyle(audioElement) {
      const containerElement = audioElement.closest('.audio-container');
      if (containerElement) {
        containerElement.classList.remove('playing');
        containerElement.classList.remove('playing-yellow');
      }
  }

  volumeControl.addEventListener("input", function() {
    clearInterval(fadeInterval); 
    const volume = this.value / 100;
    audioElements.forEach(audio => {
      audio.volume = volume;
    });
  });
  
  window.togglePlay = function(audioId, containerId) {
    const audioElement = document.getElementById(audioId);
    const containerElement = document.getElementById(containerId);

    if (audioElement.paused) {
      audioElement.play();
      containerElement.classList.add('playing');
      containerElement.classList.add('playing-yellow');
    } else {
      audioElement.pause(); 
    }
  };

  window.toggleLoop = function(audioId, buttonId) {
    const audioElement = document.getElementById(audioId);
    const buttonElement = document.getElementById(buttonId);
    audioElement.loop = !audioElement.loop;
    buttonElement.textContent = audioElement.loop ? "循環" : "不循環";
  };

  document.getElementById("pause-all").addEventListener("click", function() {
    clearInterval(fadeInterval); 
    audioElements.forEach(audio => {
      audio.pause(); 
    });
  });

  document.getElementById("set-volume-100").addEventListener("click", function() {
    clearInterval(fadeInterval);
    audioElements.forEach(audio => { audio.volume = 1; });
    volumeControl.value = 100;
  });

  document.getElementById("set-volume-16").addEventListener("click", function() {
    clearInterval(fadeInterval);
    audioElements.forEach(audio => { audio.volume = 0.16; });
    volumeControl.value = 16;
  });

  document.getElementById("set-volume-gradual").addEventListener("click", function() {
    clearInterval(fadeInterval); 
    let currentVolume = volumeControl.value / 100;
    
    fadeInterval = setInterval(function() {
      currentVolume -= 0.01;
      if (currentVolume <= 0.16) {
        clearInterval(fadeInterval);
        currentVolume = 0.16;
      }
      audioElements.forEach(audio => { audio.volume = currentVolume; });
      volumeControl.value = currentVolume * 100;
    }, 30);
  });

  document.getElementById("set-volume-gradual-to-100").addEventListener("click", function() {
    clearInterval(fadeInterval); 
    let currentVolume = volumeControl.value / 100;
    
    fadeInterval = setInterval(function() {
      currentVolume += 0.01;
      if (currentVolume >= 1) {
        clearInterval(fadeInterval);
        currentVolume = 1;
      }
      audioElements.forEach(audio => { audio.volume = currentVolume; });
      volumeControl.value = currentVolume * 100;
    }, 30);
  });

  document.getElementById("fade-out-and-stop").addEventListener("click", function() {
    clearInterval(fadeInterval); 
    let currentVolume = volumeControl.value / 100;
    
    fadeInterval = setInterval(function() {
      currentVolume -= 0.01;
      if (currentVolume <= 0) {
        clearInterval(fadeInterval);
        currentVolume = 0;

        audioElements.forEach(audio => {
          audio.pause();
        });

        audioElements.forEach(audio => { audio.volume = 1; });
        volumeControl.value = 100;
      } else {
        audioElements.forEach(audio => { audio.volume = currentVolume; });
        volumeControl.value = currentVolume * 100;
      }
    }, 30);
  });

});
</script>
</body>
</html>