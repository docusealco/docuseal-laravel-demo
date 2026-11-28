import ClipboardCopy from './elements/clipboard-copy'
import DownloadButton from './elements/download-button'
import EmbedLoading from './elements/embed-loading'
import FieldsRequired from './elements/fields-required'
import SyncTemplate from './elements/sync-template'

window.customElements.define('clipboard-copy', ClipboardCopy)
window.customElements.define('download-button', DownloadButton)
window.customElements.define('embed-loading', EmbedLoading)
window.customElements.define('fields-required', FieldsRequired)
window.customElements.define('sync-template', SyncTemplate)

document.addEventListener('submit', (e) => {
  if (!e.defaultPrevented && e.submitter) e.submitter.disabled = true
})

window.addEventListener('pageshow', (e) => {
  if (e.persisted) document.querySelectorAll('button[type="submit"]:disabled').forEach((button) => { button.disabled = false })
})
