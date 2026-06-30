self.onmessage = function(event) {
  console.log('Message from html:', event.data)
  self.postMessage('收到了')
  if (event.data == 'timer') {
    self.postMessage('timeup')
  }
}

