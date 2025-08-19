import { resolve } from 'path'

export default {
  root: 'src',
  build: {
    outDir: '../dist',
    emptyOutDir: true,
    cssCodeSplit: false,
    assetsDir: '.',
    rollupOptions: {
      input: {
        main: resolve(__dirname, 'src/js/main.js'),
        style: resolve(__dirname, 'src/scss/style.scss'),
      },
      output: {
        entryFileNames: '[name].js',
        assetFileNames: '[name][extname]',
      }
    }
  }
}
