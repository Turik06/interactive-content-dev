import assert from 'node:assert/strict'
import { randomUUID } from 'node:crypto'
import { chromium } from 'playwright-core'

const pageUrl = process.env.NOTES_URL || 'http://127.0.0.1:8001/notes'
const apiUrl = new URL('/api/notes', pageUrl).href
const title = 'Проверка сервера ' + randomUUID()
const browser = await chromium.launch()

function findNote(page) {
  return page.getByRole('listitem').filter({
    has: page.getByRole('heading', { name: title, exact: true })
  })
}

async function openNotes(page) {
  await page.goto(pageUrl)
  await page.locator('form > fieldset:not([disabled])').waitFor()
}

async function fillNote(page, text) {
  await page.getByLabel('Заголовок').fill(title)
  await page.getByLabel('Текст заметки').fill(text)
  await page.getByLabel('Категория').selectOption('study')
  await page.getByLabel('Высокий', { exact: true }).check()
  await page.getByLabel('Закрепить').check()
}

async function readTestNotes() {
  const response = await fetch(apiUrl, { headers: { Accept: 'application/json' } })
  assert.equal(response.status, 200)
  const notes = await response.json()
  return notes.filter(note => note.title === title)
}

try {
  const firstContext = await browser.newContext()
  const secondContext = await browser.newContext()
  const first = await firstContext.newPage()
  const second = await secondContext.newPage()
  const add = first.getByRole('button', { name: 'Добавить', exact: true })

  await openNotes(first)
  await fillNote(first, 'Исходный текст')
  await add.click()
  await findNote(first).waitFor()

  await openNotes(second)
  await findNote(second).getByText('Исходный текст', { exact: true }).waitFor()
  await findNote(second).getByRole('button', { name: 'Редактировать' }).click()
  await second.getByLabel('Текст заметки').fill('Исправленный текст')
  await second.getByRole('button', { name: 'Сохранить' }).click()
  await findNote(second).getByText('Исправленный текст', { exact: true }).waitFor()

  await openNotes(first)
  await findNote(first).getByText('Исправленный текст', { exact: true }).waitFor()
  await findNote(first).getByRole('button', { name: 'Удалить' }).click()
  await findNote(first).waitFor({ state: 'detached' })
  await openNotes(second)
  assert.equal(await findNote(second).count(), 0)
  assert.deepEqual(await readTestNotes(), [])
  console.log('Создание, изменение и удаление видны в обоих профилях.')

  const draft = 'Текст для повторного сохранения'
  await fillNote(first, draft)
  await first.route(apiUrl, async route => {
    // Сервер получает запрос, но браузер теряет ответ.
    await route.fetch()
    await firstContext.setOffline(true)
    await route.abort('internetdisconnected')
  }, { times: 1 })

  await add.click()
  await first.getByRole('alert').waitFor()
  assert.match(await first.getByRole('alert').innerText(), /Не удалось сохранить/)
  assert.equal(await first.getByLabel('Заголовок').inputValue(), title)
  assert.equal(await first.getByLabel('Текст заметки').inputValue(), draft)
  assert.equal(await findNote(first).count(), 0)
  const committed = await readTestNotes()
  assert.equal(committed.length, 1)
  const [beforeRetry] = committed
  assert.equal(beforeRetry.text, draft)

  await firstContext.setOffline(false)
  await add.click()
  await findNote(first).waitFor()
  await openNotes(second)
  await findNote(second).getByText(draft, { exact: true }).waitFor()

  const saved = await readTestNotes()
  assert.equal(saved.length, 1)
  assert.equal(saved[0].id, beforeRetry.id)
  assert.equal(saved[0].text, draft)
  assert.equal(saved[0].category, 'study')
  assert.equal(saved[0].priority, 'high')
  assert.equal(saved[0].pinned, true)
  console.log('Черновик сохранился после обрыва связи. После повтора в базе одна проверочная запись с ID', saved[0].id)
} finally {
  await browser.close()
}
