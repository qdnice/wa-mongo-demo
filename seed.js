const d = db.getSiblingDB("mongo_demo");
d.posts.drop();
d.posts.insertMany([
  {title:"欢迎来到 MongoDB 演示站", content:"这个站点由 Git 仓库部署，文章存储在 MongoDB 中。\n你可以通过右侧表单继续写入内容。", author:"网英平台", tag:"公告", created_at:1780000000},
  {title:"为什么选择 MongoDB", content:"MongoDB 使用文档模型，字段灵活，适合快速迭代的内容型应用。", author:"技术团队", tag:"数据库", created_at:1779900000},
  {title:"Git 部署 + 数据库", content:"代码从 Git 拉取，数据放在数据库中。发布代码不会覆盖文章内容。", author:"运维", tag:"部署", created_at:1779800000},
  {title:"一次简单的 CURD", content:"页面会读取 posts 集合，按 created_at 倒序展示，并支持插入新文章。", author:"开发", tag:"PHP", created_at:1779700000},
  {title:"下一步", content:"可以继续接入分页、搜索、Markdown 渲染和用户登录。", author:"网英平台", tag:"扩展", created_at:1779600000}
]);
print("seeded " + d.posts.countDocuments());
