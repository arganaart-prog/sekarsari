<script setup>
defineProps({
  faqs: {
    type: Array,
    default: () => []
  }
})

const activeIndex = ref(null)

function toggle(index) {
  activeIndex.value = activeIndex.value === index ? null : index
}
</script>

<template>
  <section class="faq-section">
    <div class="faq-head">
      <h2>Pertanyaan Umum (FAQ)</h2>
      <p>Punya pertanyaan? Kami punya jawabannya.</p>
    </div>

    <div class="faq-list">
      <div 
        v-for="(faq, index) in faqs" 
        :key="index" 
        class="faq-item"
        :class="{ active: activeIndex === index }"
      >
        <button class="faq-question" @click="toggle(index)">
          <span>{{ faq.q }}</span>
          <i :class="activeIndex === index ? 'ri-subtract-line' : 'ri-add-line'"></i>
        </button>
        <div class="faq-answer">
          <div class="faq-answer-inner">
            {{ faq.a }}
          </div>
        </div>
      </div>
    </div>
  </section>
</template>

<style scoped>
.faq-section {
  margin: 60px 0;
}

.faq-head {
  text-align: center;
  margin-bottom: 40px;
}

.faq-head h2 {
  font-family: Georgia, serif;
  font-size: 32px;
  color: #843c52;
  margin-bottom: 10px;
}

.faq-head p {
  color: #666;
}

.faq-list {
  max-width: 800px;
  margin: 0 auto;
  display: flex;
  flex-direction: column;
  gap: 16px;
}

.faq-item {
  border: 1px solid #eee;
  border-radius: 16px;
  background: #fff;
  overflow: hidden;
  transition: all 0.3s ease;
}

.faq-item.active {
  border-color: #b45a72;
  box-shadow: 0 4px 15px rgba(180, 90, 114, 0.08);
}

.faq-question {
  width: 100%;
  display: flex;
  align-items: center;
  justify-content: space-between;
  padding: 20px 24px;
  background: none;
  border: none;
  text-align: left;
  font-size: 16px;
  font-weight: 700;
  color: #333;
  cursor: pointer;
}

.faq-question i {
  font-size: 20px;
  color: #b45a72;
}

.faq-answer {
  max-height: 0;
  overflow: hidden;
  transition: max-height 0.3s ease-out;
}

.faq-item.active .faq-answer {
  max-height: 200px;
}

.faq-answer-inner {
  padding: 0 24px 24px;
  color: #666;
  line-height: 1.6;
}

@media (min-width: 1920px) {
  .faq-section {
    margin: 100px 0;
  }
  .faq-head {
    margin-bottom: 60px;
  }
  .faq-head h2 {
    font-size: 48px;
    margin-bottom: 20px;
  }
  .faq-head p {
    font-size: 24px;
  }
  .faq-list {
    max-width: 1200px;
    gap: 24px;
  }
  .faq-question {
    font-size: 24px;
    padding: 32px 40px;
  }
  .faq-question i {
    font-size: 28px;
  }
  .faq-item.active .faq-answer {
    max-height: 400px; /* Allow more space */
  }
  .faq-answer-inner {
    padding: 0 40px 40px;
    font-size: 20px;
    line-height: 1.8;
  }
}
</style>
